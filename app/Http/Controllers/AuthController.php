<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function showLoginForm()
    {
        return view("auth.login");
    }

    // Memproses data login
    // Memproses data login
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            "email" => ["required", "email"],
            "password" => ["required"],
        ]);

        // Coba login
        if (Auth::attempt($credentials, $request->boolean("remember"))) {
            // Jika berhasil, buat ulang session untuk mencegah fixation attack
            $request->session()->regenerate();

            // CEK ROLE PENGGUNA DAN ARAHKAN KE HALAMAN YANG TEPAT
            $userRole = Auth::user()->role;

            if (in_array($userRole, ["admin", "owner"], true)) {
                return redirect()->intended("admin/dashboard");
            } elseif ($userRole === "kasir") {
                return redirect()->intended("kasir/dashboard");
            }

            // Jika role tidak dikenali (fallback)
            return redirect("/");
        }

        // Jika gagal, kembalikan ke form login dengan pesan error
        return back()
            ->withErrors([
                "email" => "Email atau password yang Anda masukkan salah.",
            ])
            ->onlyInput("email");
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/login");
    }
}

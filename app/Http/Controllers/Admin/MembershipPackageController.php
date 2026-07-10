<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPackage;
use App\Models\PackagePriceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipPackageController extends Controller
{
    public function index()
    {
        $packages = MembershipPackage::all();
        return view("admin.packages.index", compact("packages"));
    }

    private function determineCategory($name, $durationDays)
    {
        if ($durationDays <= 1) {
            return 'harian';
        }

        $nameLower = strtolower($name);
        if (
            str_contains($nameLower, 'pelajar') || 
            str_contains($nameLower, 'lansia') || 
            str_contains($nameLower, 'siswa') || 
            str_contains($nameLower, 'mahasiswa')
        ) {
            return 'pelajar_lansia';
        }

        return 'umum';
    }

    public function store(Request $request)
    {
        $category = $this->determineCategory($request->name, $request->duration_days);
        $request->merge(['category' => $category]);

        $request->validate([
            "name" => "required|string|max:255",
            "duration_days" => "required|integer|min:1",
            "category" => "required|in:harian,umum,pelajar_lansia",
            "price" => "required|numeric|min:0",
        ]);

        MembershipPackage::create([
            "name" => $request->name,
            "duration_days" => $request->duration_days,
            "category" => $request->category,
            "price" => $request->price,
            "is_promo_active" => false,
        ]);

        return back()->with(
            "success",
            "Paket latihan baru berhasil ditambahkan!",
        );
    }
    public function update(Request $request, MembershipPackage $package)
    {
        $category = $this->determineCategory($request->name, $request->duration_days);
        $request->merge(['category' => $category]);

        $request->validate([
            "name" => "required|string|max:255",
            "duration_days" => "required|integer|min:1",
            "category" => "required|in:harian,umum,pelajar_lansia",
            "price" => "required|numeric|min:0",
            "is_promo_active" => "nullable",
            "promo_price" => "nullable|numeric|min:0",
            "promo_start_date" => "nullable|date",
            "promo_end_date" => "nullable|date|after_or_equal:promo_start_date",
        ]);

        // Cek jika harga normal berubah, catat ke riwayat (Audit)
        if ($package->price != $request->price) {
            PackagePriceHistory::create([
                "package_id" => $package->id,
                "old_price" => $package->price,
                "new_price" => $request->price,
                "changed_by" => Auth::id(), // Menyimpan ID Admin yang merubah
            ]);
        }

        // Cek status checkbox promo
        $isPromoActive = $request->has("is_promo_active");

        $package->update([
            "name" => $request->name,
            "duration_days" => $request->duration_days,
            "category" => $request->category,
            "price" => $request->price,
            "is_promo_active" => $isPromoActive,
            "promo_price" => $isPromoActive ? $request->promo_price : null,
            "promo_start_date" => $isPromoActive
                ? $request->promo_start_date
                : null,
            "promo_end_date" => $isPromoActive
                ? $request->promo_end_date
                : null,
        ]);

        return back()->with(
            "success",
            "Data paket dan promo berhasil diperbarui!",
        );
    }

    public function destroy(MembershipPackage $package)
    {
        // Cegah penghapusan jika paket sudah memiliki riwayat transaksi agar data keuangan tidak rusak
        if ($package->membershipTransactions()->exists()) {
            return back()->with(
                "error",
                "Paket tidak dapat dihapus karena sudah pernah ditransaksikan. Ubah harga atau nonaktifkan saja.",
            );
        }

        $package->delete();
        return back()->with("success", "Paket berhasil dihapus!");
    }
}

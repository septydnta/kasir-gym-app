<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ActivateRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\MemberProfileResource;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /**
     * Dummy hash untuk perlindungan timing attack pada login/aktivasi.
     */
    private const DUMMY_HASH = '$2y$12$e8F0s6aKk8c5gUqN5bF3u.fD1eC2gH3jK4lM5nO6pQ7rS8tU9vW0x';

    /**
     * Aktivasi akun member pertama kali menggunakan kode aktivasi dari kasir/admin.
     */
    public function activate(ActivateRequest $request): JsonResponse
    {
        $memberCode = trim($request->input('member_code'));
        $userIpKey = 'lockout:activate:' . $memberCode . ':' . $request->ip();
        $globalKey = 'lockout:activate:global:' . $memberCode;

        // Cek lockout per member_code + IP (5 percobaan gagal berturut-turut)
        if (RateLimiter::tooManyAttempts($userIpKey, 5)) {
            $seconds = RateLimiter::availableIn($userIpKey);
            $minutes = ceil($seconds / 60);
            return response()->json([
                'message' => "Terlalu banyak percobaan aktivasi gagal dari perangkat ini. Silakan coba lagi dalam {$minutes} menit.",
                'data' => null,
            ], 429);
        }

        // Cek lockout global per member_code (20 percobaan gagal)
        if (RateLimiter::tooManyAttempts($globalKey, 20)) {
            $seconds = RateLimiter::availableIn($globalKey);
            $minutes = ceil($seconds / 60);
            return response()->json([
                'message' => "Aktivasi untuk akun ini dikunci sementara karena terlalu banyak percobaan gagal. Silakan coba lagi dalam {$minutes} menit.",
                'data' => null,
            ], 429);
        }

        $member = Member::where('member_code', $memberCode)->first();

        // Timing attack protection: selalu jalankan Hash::check
        $hashToCheck = ($member && $member->activation_code) ? $member->activation_code : self::DUMMY_HASH;
        $isValidCode = Hash::check($request->input('activation_code'), $hashToCheck);

        $isExpired = !$member || !$member->activation_code_expires_at || $member->activation_code_expires_at->isPast();

        if (!$member || !$isValidCode || $isExpired) {
            RateLimiter::hit($userIpKey, 15 * 60);
            RateLimiter::hit($globalKey, 15 * 60);
            return response()->json([
                'message' => 'Kode member atau kode aktivasi tidak valid.',
                'data' => null,
            ], 422);
        }

        // Aktivasi berhasil: bersihkan rate limiter
        RateLimiter::clear($userIpKey);
        RateLimiter::clear($globalKey);

        // Update PIN dan kosongkan kode aktivasi menggunakan forceFill
        $member->forceFill([
            'password' => $request->input('pin'),
            'activation_code' => null,
            'activation_code_expires_at' => null,
        ])->save();

        // Cabut semua token lama milik member
        $member->tokens()->delete();

        return response()->json([
            'message' => 'Aktivasi akun berhasil. Silakan login menggunakan kode member dan PIN Anda.',
            'data' => null,
        ]);
    }

    /**
     * Login member menggunakan member_code + PIN 6 digit.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $memberCode = trim($request->input('member_code'));
        $userIpKey = 'lockout:login:' . $memberCode . ':' . $request->ip();
        $globalKey = 'lockout:login:global:' . $memberCode;

        // Cek lockout per member_code + IP (5 percobaan gagal berturut-turut)
        if (RateLimiter::tooManyAttempts($userIpKey, 5)) {
            $seconds = RateLimiter::availableIn($userIpKey);
            $minutes = ceil($seconds / 60);
            return response()->json([
                'message' => "Terlalu banyak percobaan login gagal dari perangkat ini. Silakan coba lagi dalam {$minutes} menit.",
                'data' => null,
            ], 429);
        }

        // Cek lockout global per member_code (20 percobaan gagal)
        if (RateLimiter::tooManyAttempts($globalKey, 20)) {
            $seconds = RateLimiter::availableIn($globalKey);
            $minutes = ceil($seconds / 60);
            return response()->json([
                'message' => "Akun dikunci sementara karena terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$minutes} menit.",
                'data' => null,
            ], 429);
        }

        $member = Member::where('member_code', $memberCode)->first();

        // Timing attack protection: selalu jalankan Hash::check terhadap dummy hash jika member/password tidak ada
        $passwordToCheck = ($member && $member->password) ? $member->password : self::DUMMY_HASH;
        $isValidPin = Hash::check($request->input('pin'), $passwordToCheck);

        if (!$member || !$member->password || !$isValidPin) {
            RateLimiter::hit($userIpKey, 15 * 60);
            RateLimiter::hit($globalKey, 15 * 60);
            return response()->json([
                'message' => 'Kode member atau PIN salah.',
                'data' => null,
            ], 401);
        }

        // Login berhasil: reset percobaan gagal
        RateLimiter::clear($userIpKey);
        RateLimiter::clear($globalKey);

        // Buat token Sanctum dengan ability 'member' dan masa berlaku 30 hari
        $expiresAt = now()->addDays(30);
        $token = $member->createToken('member-mobile-app', ['member'], $expiresAt);

        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt->toIso8601String(),
                'member' => new MemberProfileResource($member),
            ],
        ]);
    }

    /**
     * Logout member (mencabut token aktif saat ini).
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil. Sesi telah diakhiri.',
            'data' => null,
        ]);
    }
}

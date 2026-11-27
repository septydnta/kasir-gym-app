<?php

use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MemberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Hasya Gym API berjalan',
    ]);
});

Route::get('/cron/update-member-status', function (Request $request) {
    $secret = (string) config('services.cron.secret');
    $bearer = (string) $request->bearerToken();

    if ($secret === '' || !hash_equals($secret, $bearer)) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized',
        ], 401);
    }

    Artisan::call('gym:update-member-status');

    return response()->json([
        'success' => true,
        'message' => 'Status member berhasil diperbarui.',
    ]);
});

/*
|--------------------------------------------------------------------------
| API Versi 1 (Member Mobile App)
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    // Rute Publik (Auth) dengan rate limit ketat per IP (5 request per menit)
    Route::prefix('auth')->middleware(['throttle:5,1'])->group(function () {
        Route::post('/activate', [AuthController::class, 'activate']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Rute Terproteksi Member (Wajib Sanctum + Member token ability)
    Route::middleware(['auth:sanctum', 'member.auth'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/me', [MemberController::class, 'me']);
        Route::get('/membership', [MemberController::class, 'membership']);
        Route::get('/membership/history', [MemberController::class, 'membershipHistory']);

        Route::get('/attendances', [AttendanceController::class, 'index']);
    });
});

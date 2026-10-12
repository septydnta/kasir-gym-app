<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSPKController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Kasir\CashierDashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Halaman Publik / Autentikasi
|--------------------------------------------------------------------------
*/
Route::get("/", function () {
    return redirect()->route("login");
});
Route::get("/login", [AuthController::class, "showLoginForm"])->name("login");
Route::post("/login", [AuthController::class, "login"])->name("login.post");
Route::post("/logout", [AuthController::class, "logout"])->name("logout");

/*
|--------------------------------------------------------------------------
| Rute Internal (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware(["auth"])->group(function () {
    Route::get("/profile", [ProfileController::class, "edit"])->name("profile.edit");
    Route::put("/profile", [ProfileController::class, "update"])->name("profile.update");
    // ==========================================
    // 1. Rute Admin
    // ==========================================
    Route::prefix("admin")
        ->middleware(['role:admin,owner'])
        ->name("admin.")
        ->group(function () {
            Route::get("/dashboard", [
                AdminDashboardController::class,
                "index",
            ])->name("dashboard");
            Route::get("/spk", [AdminSPKController::class, "index"])->name(
                "spk.index",
            );

            // Rute Ekspor Data Member
            Route::get("/members/export/excel", [
                MemberController::class,
                "exportExcel",
            ])->name("members.export.excel");
            Route::get("/members/export/pdf", [
                MemberController::class,
                "exportPdf",
            ])->name("members.export.pdf");
            Route::resource("members", MemberController::class);
            Route::post("/members/{member}/activation-code", [
                MemberController::class,
                "generateActivationCode",
            ])->name("members.activation-code");
            Route::resource(
                "packages",
                \App\Http\Controllers\Admin\MembershipPackageController::class,
            );
                // Rute Manajemen User
                Route::resource(
                    "users",
                    \App\Http\Controllers\Admin\AdminUserController::class,
                );

            // Tambahkan rute baru ini:
            Route::get("/members/import/template", [
                \App\Http\Controllers\Admin\MemberController::class,
                "downloadTemplate",
            ])->name("members.template");
            Route::post("/members/import", [
                \App\Http\Controllers\Admin\MemberController::class,
                "importExcel",
            ])->name("members.import");

            Route::get("/reports/transactions", [
                \App\Http\Controllers\Admin\ReportController::class,
                "transactions",
            ])->name("reports.transactions");
            Route::get("/reports/products", [
                \App\Http\Controllers\Admin\ReportController::class,
                "products",
            ])->name("reports.products");

            Route::get("/spk", [AdminSPKController::class, "index"])->name(
                "spk.index",
            );

            Route::resource(
                "products",
                \App\Http\Controllers\Admin\ProductController::class,
            );

            Route::get("/attendances", [
                \App\Http\Controllers\Admin\AdminAttendanceController::class,
                "index",
            ])->name("attendances.index");

            Route::get("/stocks", [
                \App\Http\Controllers\Admin\ProductStockController::class,
                "index",
            ])->name("stocks.index");
            Route::post("/stocks/{id}/add", [
                \App\Http\Controllers\Admin\ProductStockController::class,
                "addStock",
            ])->name("stocks.add");

            // Rute Pengeluaran (Hanya fungsi index, store, dan destroy yang kita gunakan)
            Route::resource(
                "/expenses",
                \App\Http\Controllers\Admin\ExpenseController::class,
            )->except(["create", "show", "edit", "update"]);

            // Rute Laporan Keuangan Eksekutif (Laba Rugi)
            Route::get("/reports/finance", [
                \App\Http\Controllers\Admin\ExpenseController::class,
                "financialReport",
            ])->name("reports.finance");

            // Rute Laporan Shift Kasir
            Route::resource(
                "shifts",
                \App\Http\Controllers\Admin\AdminShiftController::class
            )->only(["index", "show"]);
        });

    // ==========================================
    // RUTE KHUSUS KASIR (FRONT DESK)
    // ==========================================
    Route::prefix("kasir")
        ->middleware(['role:kasir,admin'])
        ->name("kasir.")
        ->group(function () {
            // Dashboard & Shift
            Route::get("/dashboard", [
                \App\Http\Controllers\Kasir\CashierDashboardController::class,
                "index",
            ])->name("dashboard");
            Route::post("/shift/open", [
                \App\Http\Controllers\Kasir\CashierDashboardController::class,
                "openShift",
            ])->name("shift.open");
            Route::post("/shift/close", [
                \App\Http\Controllers\Kasir\CashierDashboardController::class,
                "closeShift",
            ])->name("shift.close");

            // Pencarian dan Profil Member untuk Kasir
            Route::get("/members", [
                \App\Http\Controllers\Kasir\CashierMemberController::class,
                "index",
            ])->name("members.index");

            // Registrasi Member (create harus di atas {member})
            Route::get("/members/create", [
                \App\Http\Controllers\Kasir\CashierMemberController::class,
                "create",
            ])->name("members.create");
            Route::post("/members", [
                \App\Http\Controllers\Kasir\CashierMemberController::class,
                "store",
            ])->name("members.store");

            Route::get("/members/{member}", [
                \App\Http\Controllers\Kasir\CashierMemberController::class,
                "show",
            ])->name("members.show");
            Route::post("/members/{member}/activation-code", [
                \App\Http\Controllers\Kasir\CashierMemberController::class,
                "generateActivationCode",
            ])->name("members.activation-code");

            // POS (Point of Sale)
            Route::get("/pos", [
                \App\Http\Controllers\Kasir\POSController::class,
                "index",
            ])->name("pos.index");
            Route::post("/pos/membership", [
                \App\Http\Controllers\Kasir\POSController::class,
                "storeMembership",
            ])->name("pos.membership");
            Route::post("/pos/clear-pending", [
                \App\Http\Controllers\Kasir\POSController::class,
                "clearPendingHarian",
            ])->name("pos.clear-pending");

            // TRANSAKSI F&B
            Route::post("/pos/product", [
                \App\Http\Controllers\Kasir\POSController::class,
                "storeProduct",
            ])->name("pos.product");

            // AJAX: Detail member untuk POS
            Route::get("/pos/member-detail", [
                \App\Http\Controllers\Kasir\POSController::class,
                "getMemberDetail",
            ])->name("pos.member-detail");

            // 👇👇👇 RUTE TIKET HARIAN BARU 👇👇👇
            Route::get("/pos/harian", [
                \App\Http\Controllers\Kasir\POSController::class,
                "harian",
            ])->name("pos.harian");
            // Mengizinkan GET dan POST pada rute yang sama
            Route::match(["get", "post"], "/pos/harian", [
                \App\Http\Controllers\Kasir\POSController::class,
                "harian",
            ])->name("pos.harian");
            // 👆👆👆 =========================== 👆👆👆

            Route::get("/attendance", [
                \App\Http\Controllers\Kasir\CashierAttendanceController::class,
                "index",
            ])->name("attendance.index");
            Route::post("/attendance", [
                \App\Http\Controllers\Kasir\CashierAttendanceController::class,
                "store",
            ])->name("attendance.store");
        });

    // (Rute Eksklusif Role Admin disembunyikan sementara sampai middleware 'role' siap)
});

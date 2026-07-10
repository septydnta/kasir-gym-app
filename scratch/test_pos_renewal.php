<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Member;
use App\Models\MembershipPackage;
use App\Models\Transaction;
use App\Models\MembershipTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

DB::beginTransaction();

try {
    // 1. Get or create a package
    $package = MembershipPackage::where('category', 'umum')->first();
    if (!$package) {
        $package = MembershipPackage::create([
            'name' => 'UMUM TEST',
            'duration_days' => 30,
            'category' => 'umum',
            'price' => 50000,
        ]);
    }

    echo "Using Package: " . $package->name . " (Duration: " . $package->duration_days . " days, Price: " . $package->price . ")" . PHP_EOL;

    // 2. Create a test member
    $member = Member::create([
        'name' => 'TEST RENEWAL MEMBER',
        'instagram' => 'test_renewal',
        'member_code' => 'MEM-TESTRENEWAL-9999',
        'age' => 25,
        'status' => 'aktif',
    ]);

    echo "Created Member: " . $member->name . " (" . $member->member_code . ")" . PHP_EOL;

    // 3. Simulate first purchase in POS
    $transaction1 = Transaction::create([
        'cashier_id' => 1, // Assume cashier ID 1
        'member_id' => $member->id,
        'package_id' => $package->id,
        'transaction_type' => 'membership',
        'total_amount' => $package->price,
        'payment_method' => 'Tunai',
        'cash_received' => $package->price,
    ]);

    $activeFrom1 = Carbon::now();
    $activeUntil1 = $activeFrom1->copy()->addDays($package->duration_days);

    MembershipTransaction::create([
        'transaction_id' => $transaction1->id,
        'member_id' => $member->id,
        'package_id' => $package->id,
        'amount_paid' => $package->price,
        'active_from' => $activeFrom1,
        'active_until' => $activeUntil1,
    ]);

    echo "First purchase recorded: From " . $activeFrom1->toDateString() . " to " . $activeUntil1->toDateString() . PHP_EOL;

    // 4. Simulate renewal in POS
    $transaction2 = Transaction::create([
        'cashier_id' => 1,
        'member_id' => $member->id,
        'package_id' => $package->id,
        'transaction_type' => 'membership',
        'total_amount' => $package->price,
        'payment_method' => 'Tunai',
        'cash_received' => $package->price,
    ]);

    // Apply the updated logic from POSController
    $activeFrom2 = Carbon::now();
    $lastTx = MembershipTransaction::where('member_id', $member->id)
        ->orderBy('active_until', 'desc')
        ->first();

    if ($lastTx && Carbon::parse($lastTx->active_until)->isFuture()) {
        $activeFrom2 = Carbon::parse($lastTx->active_until)->addDay()->startOfDay();
    }

    $activeUntil2 = $activeFrom2->copy()->addDays($package->duration_days);

    MembershipTransaction::create([
        'transaction_id' => $transaction2->id,
        'member_id' => $member->id,
        'package_id' => $package->id,
        'amount_paid' => $package->price,
        'active_from' => $activeFrom2,
        'active_until' => $activeUntil2,
    ]);

    echo "Second purchase (renewal) recorded: From " . $activeFrom2->toDateString() . " to " . $activeUntil2->toDateString() . PHP_EOL;

    // 5. Verification
    $txs = MembershipTransaction::where('member_id', $member->id)->orderBy('active_from', 'asc')->get();
    echo "Verification - Total Membership Transactions: " . $txs->count() . PHP_EOL;
    foreach ($txs as $i => $tx) {
        echo "  [" . ($i+1) . "] Package: " . $tx->package->name . ", From: " . $tx->active_from->toDateString() . ", Until: " . $tx->active_until->toDateString() . PHP_EOL;
    }

    // Check assertion
    if ($txs->count() == 2) {
        $expectedFrom2 = $activeUntil1->copy()->addDay()->startOfDay();
        if ($txs[1]->active_from->toDateString() === $expectedFrom2->toDateString()) {
            echo "SUCCESS: Dates are sequential and do not overlap!" . PHP_EOL;
        } else {
            echo "FAIL: Expected active_from of renewal to be " . $expectedFrom2->toDateString() . ", but got " . $txs[1]->active_from->toDateString() . PHP_EOL;
        }
    } else {
        echo "FAIL: Expected 2 transactions, but got " . $txs->count() . PHP_EOL;
    }

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
} finally {
    DB::rollBack();
    echo "Transaction rolled back (DB remains clean)." . PHP_EOL;
}

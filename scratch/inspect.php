<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$members = App\Models\Member::with('membershipTransactions.package')->get();
foreach ($members as $m) {
    if ($m->renewal_count > 0 || $m->membershipTransactions->count() > 0) {
        echo 'Member: ' . $m->name . ' (' . $m->member_code . '), status: ' . $m->status . ', renewal_count: ' . $m->renewal_count . PHP_EOL;
        echo '  Transactions count: ' . $m->membershipTransactions->count() . PHP_EOL;
        foreach ($m->membershipTransactions as $tx) {
            echo '    - Package: ' . ($tx->package->name ?? 'N/A') . ', Active From: ' . ($tx->active_from ? $tx->active_from->toDateString() : 'N/A') . ', Active Until: ' . ($tx->active_until ? $tx->active_until->toDateString() : 'N/A') . ', Dibeli: ' . $tx->created_at . PHP_EOL;
        }
    }
}

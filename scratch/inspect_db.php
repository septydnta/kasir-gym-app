<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$member = App\Models\Member::where('member_code', 'MEM-INDAHPMT-0040')->first();
if ($member) {
    echo "Member ID: " . $member->id . PHP_EOL;
    $txs = DB::table('membership_transactions')->where('member_id', $member->id)->get();
    echo "Transactions count in DB table: " . $txs->count() . PHP_EOL;
    foreach ($txs as $tx) {
        echo "  ID: " . $tx->id . ", tx_id: " . $tx->transaction_id . ", from: " . $tx->active_from . ", until: " . $tx->active_until . ", created_at: " . $tx->created_at . PHP_EOL;
    }
} else {
    echo "Member not found" . PHP_EOL;
}

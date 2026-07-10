<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Member;
use Carbon\Carbon;

echo "--- PRODUCTS IN DATABASE ---\n";
$products = Product::all();
foreach ($products as $p) {
    echo "ID: {$p->id} | Name: {$p->name} | Stock: {$p->stock} | Expiry: " . ($p->expiry_date ? $p->expiry_date->toDateString() : 'NULL') . "\n";
}

echo "\n--- EXPIRING MEMBERS IN DATABASE ---\n";
$members = Member::where("status", "aktif")->get();
foreach ($members as $m) {
    $latest = $m->membershipTransactions()->orderBy('created_at', 'desc')->first();
    echo "ID: {$m->id} | Name: {$m->name} | Code: {$m->member_code} | Active Until: " . ($latest ? $latest->active_until : 'NULL') . "\n";
}

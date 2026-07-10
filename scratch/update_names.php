<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Member;
use App\Models\Product;
use App\Models\MembershipPackage;

echo "Updating Member names to uppercase...\n";
Member::chunk(100, function ($members) {
    foreach ($members as $m) {
        $m->name = $m->getRawOriginal('name');
        $m->save();
    }
});

echo "Updating Product names to uppercase...\n";
Product::chunk(100, function ($products) {
    foreach ($products as $p) {
        $p->name = $p->getRawOriginal('name');
        $p->save();
    }
});

echo "Updating MembershipPackage names to uppercase...\n";
MembershipPackage::chunk(100, function ($packages) {
    foreach ($packages as $pkg) {
        $pkg->name = $pkg->getRawOriginal('name');
        $pkg->save();
    }
});

echo "Finished updating all names in the database to uppercase!\n";

<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (App\Models\MembershipPackage::all() as $p) {
    echo "ID: {$p->id} | Name: {$p->name} | Category: {$p->category} | Price: {$p->price} | Days: {$p->duration_days}\n";
}

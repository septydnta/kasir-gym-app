<?php
require 'vendor/autoload.php';
use Carbon\Carbon;

$c1 = Carbon::parse('2026-06-02');
$c2 = Carbon::parse('2026-06-09');

echo "diffInMonths: ";
var_dump($c1->diffInMonths($c2));

echo "diffInMonths with absolute=false: ";
var_dump($c1->diffInMonths($c2, false));

echo "diffInMonths cast to int: ";
var_dump((int)$c1->diffInMonths($c2));

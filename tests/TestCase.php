<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $activeDb = config('database.connections.' . config('database.default') . '.database');

        if ($activeDb !== 'kasir_gym_testing') {
            throw new RuntimeException(
                "PENGAMAN AKTIF: Test dibatalkan karena database aktif adalah '{$activeDb}'. Database pengujian HARUS 'kasir_gym_testing'!"
            );
        }
    }
}

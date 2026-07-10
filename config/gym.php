<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Loyalty Promo Prices for Monthly Members
    |--------------------------------------------------------------------------
    |
    | Defines the special promotional prices for monthly membership packages
    | when members reach their 4th, 8th, 12th renewal (renewal_count % 4 === 0).
    | Note: renewal_count is incremented after each renewal payment.
    |
    | Package IDs:
    |   1 = UMUM       (Rp135.000 → promo Rp95.000)
    |   3 = PELAJAR & LANSIA (Rp120.000 → promo Rp90.000)
    |
    */
    'loyalty_promo_prices' => [
        1 => env('GYM_LOYALTY_PRICE_UMUM', 95000),      // Paket Umum
        3 => env('GYM_LOYALTY_PRICE_PELAJAR', 90000),   // Paket Pelajar & Lansia
    ],
];

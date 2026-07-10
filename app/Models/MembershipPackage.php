<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPackage extends Model
{
    protected $fillable = [
        "name",
        "duration_days",
        "category",
        "price",
        "is_promo_active",
        "promo_price",
        "promo_start_date",
        "promo_end_date",
    ];

    protected $casts = [
        "is_promo_active" => "boolean",
        "price" => "decimal:2",
        "promo_price" => "decimal:2",
        "promo_start_date" => "date",
        "promo_end_date" => "date",
    ];

    public function membershipTransactions(): HasMany
    {
        return $this->hasMany(MembershipTransaction::class, "package_id");
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PackagePriceHistory::class, "package_id");
    }

    public function getNameAttribute($value)
    {
        return mb_strtoupper($value, 'UTF-8');
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = mb_strtoupper($value, 'UTF-8');
    }
}

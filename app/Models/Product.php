<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        "name",
        "type",
        "price",
        "stock",
        "expiry_date",
        "image",
    ];

    protected $casts = [
        "price" => "decimal:2",
        "expiry_date" => "date",
    ];

    public function fnbTransactionDetails(): HasMany
    {
        return $this->hasMany(FnBTransactionDetail::class, "product_id");
    }

    public function restocks(): HasMany
    {
        return $this->hasMany(ProductRestock::class, "product_id");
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRestock extends Model
{
    protected $fillable = [
        "product_id",
        "quantity",
        "expiry_date",
        "admin_id",
        "restock_date",
    ];

    protected $casts = [
        "expiry_date" => "date",
        "restock_date" => "date",
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id");
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, "admin_id");
    }
}

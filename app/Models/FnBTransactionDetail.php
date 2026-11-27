<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FnBTransactionDetail extends Model
{
    protected $table = "fnb_transaction_details";

    protected $fillable = [
        "transaction_id",
        "product_id",
        "quantity",
        "price_at_transaction",
        "subtotal",
    ];

    protected $casts = [
        "price_at_transaction" => "decimal:2",
        "subtotal" => "decimal:2",
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, "transaction_id");
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id")->withTrashed();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    protected $fillable = [
        "cashier_id",
        "start_balance",
        "end_balance",
        "expected_balance",
        "start_time",
        "end_time",
        "status",
        "total_revenue",
        "difference",
    ];

    protected $casts = [
        "start_balance" => "decimal:2",
        "end_balance" => "decimal:2",
        "expected_balance" => "decimal:2",
        "total_revenue" => "decimal:2",
        "difference" => "decimal:2",
        "start_time" => "datetime",
        "end_time" => "datetime",
    ];

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, "cashier_id");
    }
}

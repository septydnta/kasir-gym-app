<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoHistory extends Model
{
    protected $fillable = [
        "member_id",
        "promo_name",
        "final_score",
        "period", // Contoh format: '2026-06'
    ];

    protected $casts = [
        "final_score" => "decimal:4", // 4 desimal sesuai format nilai preferensi SPK
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, "member_id");
    }
}

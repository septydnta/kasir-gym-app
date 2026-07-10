<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipTransaction extends Model
{
    protected $fillable = [
        "transaction_id",
        "member_id",
        "package_id",
        "amount_paid",
        "active_from",
        "active_until",
        "bulan_iuran",
        "is_loyalty_claim",
        "queue_number",
    ];

    protected $casts = [
        "amount_paid" => "decimal:2",
        "active_from" => "date",
        "active_until" => "date",
        "is_loyalty_claim" => "boolean",
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, "transaction_id");
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, "member_id");
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(MembershipPackage::class, "package_id");
    }
}

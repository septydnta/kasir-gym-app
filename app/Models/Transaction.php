<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    protected $fillable = [
        "cashier_id",
        "member_id",
        "package_id",
        "transaction_type",
        "total_amount",
        "discount",
        "payment_method",
        "cash_received",
    ];

    protected $casts = [
        "total_amount" => "decimal:2",
    ];

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, "cashier_id")->withTrashed();
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, "member_id");
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(MembershipPackage::class, "package_id");
    }

    public function membershipTransaction(): HasOne
    {
        return $this->hasOne(MembershipTransaction::class, "transaction_id");
    }

    public function fnbTransactionDetails(): HasMany
    {
        return $this->hasMany(FnBTransactionDetail::class, "transaction_id");
    }
}

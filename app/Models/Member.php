<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        "name",
        "instagram",
        "member_code",
        "age",
        "status",
        "renewal_count",
        "daily_visit_count",
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, "member_id");
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, "member_id");
    }

    public function membershipTransactions(): HasMany
    {
        return $this->hasMany(MembershipTransaction::class, "member_id");
    }

    public function promoHistories(): HasMany
    {
        return $this->hasMany(PromoHistory::class, "member_id");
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

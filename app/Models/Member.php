<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        "name",
        "instagram",
        "member_code",
        "age",
        "status",
        "password",
        "activation_code",
        "activation_code_expires_at",
        "renewal_count",
        "daily_visit_count",
    ];

    protected $hidden = [
        "password",
        "activation_code",
        "activation_code_expires_at",
        "remember_token",
    ];

    protected $casts = [
        "password" => "hashed",
        "activation_code_expires_at" => "datetime",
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

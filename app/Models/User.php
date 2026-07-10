<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        "name",
        "email",
        "password",
        "phone_number",
        "role",
        "photo_profile",
    ];

    protected $hidden = ["password", "remember_token"];

    protected $casts = [
        "email_verified_at" => "datetime",
        "password" => "hashed",
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, "cashier_id");
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, "cashier_id");
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, "user_id");
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, "user_id");
    }

    public function productRestocks(): HasMany
    {
        return $this->hasMany(ProductRestock::class, "admin_id");
    }

    public function packagePriceHistories(): HasMany
    {
        return $this->hasMany(PackagePriceHistory::class, "changed_by");
    }
}

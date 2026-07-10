<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackagePriceHistory extends Model
{
    protected $fillable = [
        "package_id",
        "old_price",
        "new_price",
        "changed_by",
    ];

    protected $casts = [
        "old_price" => "decimal:2",
        "new_price" => "decimal:2",
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(MembershipPackage::class, "package_id");
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, "changed_by");
    }
}

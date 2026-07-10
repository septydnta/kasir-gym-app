<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = ["member_id", "check_in_time"];

    protected $casts = [
        "check_in_time" => "datetime",
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, "member_id");
    }
}

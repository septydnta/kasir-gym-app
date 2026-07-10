<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SawCriterion extends Model
{
    protected $table = "saw_criteria";

    protected $fillable = ["code", "name", "weight", "type"];

    protected $casts = [
        "weight" => "decimal:2",
    ];
}

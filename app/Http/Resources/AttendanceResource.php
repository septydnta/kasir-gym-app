<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $checkInTime = $this->check_in_time ? Carbon::parse($this->check_in_time) : null;

        return [
            'id' => $this->id,
            'check_in_time' => $checkInTime?->toIso8601String(),
            'date_formatted' => $checkInTime?->translatedFormat('d F Y'),
            'time_formatted' => $checkInTime?->format('H:i'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

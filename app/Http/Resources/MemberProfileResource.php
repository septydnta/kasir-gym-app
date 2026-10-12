<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'member_code' => $this->member_code,
            'name' => $this->name,
            'instagram' => $this->instagram,
            'age' => $this->age,
            'status' => $this->status,
            'renewal_count' => $this->renewal_count,
            'daily_visit_count' => $this->daily_visit_count,
            'registered_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

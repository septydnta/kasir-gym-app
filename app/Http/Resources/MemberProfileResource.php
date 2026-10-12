<?php

namespace App\Http\Resources;

use App\Services\MemberMembershipService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberProfileResource extends JsonResource
{
    protected ?string $calculatedStatus = null;

    /**
     * Set status hasil perhitungan MemberMembershipService secara eksplisit jika sudah dihitung.
     */
    public function withCalculatedStatus(?string $status): self
    {
        $this->calculatedStatus = $status;
        return $this;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $status = $this->calculatedStatus;
        if ($status === null && $this->resource) {
            $membershipService = app(MemberMembershipService::class);
            $activeMembership = $membershipService->getActiveMembership($this->resource);
            $status = $activeMembership['status'];
        }

        return [
            'id' => $this->id,
            'member_code' => $this->member_code,
            'name' => $this->name,
            'instagram' => $this->instagram,
            'age' => $this->age,
            'status' => $status ?? $this->status,
            'renewal_count' => $this->renewal_count,
            'daily_visit_count' => $this->daily_visit_count,
            'registered_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

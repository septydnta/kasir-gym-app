<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MembershipTransactionResource extends JsonResource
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
            'transaction_id' => $this->transaction_id,
            'amount_paid' => (float) $this->amount_paid,
            'active_from' => $this->active_from ? $this->active_from->toDateString() : null,
            'active_until' => $this->active_until ? $this->active_until->toDateString() : null,
            'bulan_iuran' => $this->bulan_iuran,
            'is_loyalty_claim' => (bool) $this->is_loyalty_claim,
            'queue_number' => $this->queue_number,
            'created_at' => $this->created_at?->toIso8601String(),
            'package' => $this->package ? [
                'id' => $this->package->id,
                'name' => $this->package->name,
                'duration_days' => $this->package->duration_days,
                'category' => $this->package->category,
                'price' => (float) $this->package->price,
            ] : null,
            'transaction' => $this->transaction ? [
                'payment_method' => $this->transaction->payment_method,
                'total_amount' => (float) $this->transaction->total_amount,
                'discount' => (int) $this->transaction->discount,
            ] : null,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PolicyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->public_id,
            'policy_number' => $this->policy_number,
            'status'        => $this->status,
            'issued_at'     => $this->issued_at,
            'valid_from'    => $this->valid_from,
            'valid_until'   => $this->valid_until,
            'client'        => new ClientResource($this->whenLoaded('client')),
            'vehicle'       => new VehicleResource($this->whenLoaded('vehicle')),
            'offer'         => new OfferResource($this->whenLoaded('offer')),
            'payment'       => new PaymentResource($this->whenLoaded('payment')),
        ];

    }
}

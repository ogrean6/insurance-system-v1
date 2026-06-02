<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->public_id,
            'status'     => $this->status,
            'expires_at' => $this->expires_at,
            'offers'     => OfferResource::collection($this->whenLoaded('offers')),
        ];
    }
}

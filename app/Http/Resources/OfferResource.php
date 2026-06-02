<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'offer_code'   => $this->offer_code,
            'package_name' => $this->package_name,
            'premium'      => [
                'amount'   => $this->premium_amount,
                'currency' => $this->premium_currency,
            ],
            'deductible'   => [
                'amount'   => $this->deductible_amount,
                'currency' => $this->deductible_currency,
            ],
            'coverage'        => $this->coverage,
            'duration_months' => $this->duration_months,
            'status'          => $this->status,
        ];
    }
}

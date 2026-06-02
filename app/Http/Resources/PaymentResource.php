<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'transaction_id' => $this->gateway_transaction_id,
            'amount'         => $this->amount,
            'currency'       => $this->currency,
            'status'         => $this->status,
            'paid_at'        => $this->paid_at,
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->public_id,
            'first_name'  => $this->first_name,
            'last_name'   => $this->last_name,
            'national_id_number' => $this->national_id_number,
            'email'       => $this->email,
            'phone'       => $this->phone,
            'address'     => [
                'street'      => $this->street,
                'number'      => $this->street_number,
                'city'        => $this->city,
                'county'      => $this->county,
                'postal_code' => $this->postal_code,
            ],
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->public_id,
            'make'                  => $this->make,
            'model'                 => $this->model,
            'year'                  => $this->year,
            'chassis_number'        => $this->chassis_number,
            'engine_displacement_cc'=> $this->engine_displacement_cc,
            'fuel_type'             => $this->fuel_type,
            'estimated_value'       => $this->estimated_value,
            'purchase_date'         => $this->purchase_date,
            'client'                => new ClientResource($this->whenLoaded('client')),
        ];
    }
}

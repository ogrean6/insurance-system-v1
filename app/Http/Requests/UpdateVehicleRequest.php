<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vehicle = Vehicle::where('public_id', $this->route('public_id'))->firstOrFail();
        return [
            'make'                   => 'sometimes|string|max:100',
            'model'                  => 'sometimes|string|max:100',
            'year'                   => 'sometimes|integer|min:1900|max:' . now()->year,
            'chassis_number'         => 'sometimes|string|max:17|unique:vehicles,chassis_number,' . $vehicle->id,
            'engine_displacement_cc' => 'nullable|integer|min:0',
            'fuel_type'              => 'sometimes|in:petrol,diesel,hybrid,electric',
            'estimated_value'        => 'sometimes|numeric|min:0',
            'purchase_date'          => 'sometimes|date',
        ];
    }
}

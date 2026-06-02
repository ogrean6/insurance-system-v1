<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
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
        return [
            'make'                   => 'required|string|max:100',
            'model'                  => 'required|string|max:100',
            'year'                   => 'required|integer|min:1900|max:' . now()->year,
            'chassis_number'         => 'required|string|max:17|unique:vehicles',
            'engine_displacement_cc' => 'nullable|integer|min:0',
            'fuel_type'              => 'required|in:petrol,diesel,hybrid,electric',
            'estimated_value'        => 'required|numeric|min:0',
            'purchase_date'          => 'required|date',

        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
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
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'national_id_number' => 'required|string|size:13|unique:clients',
            'email'        => 'required|email|unique:clients',
            'phone'        => 'required|string|max:20',
            'street'       => 'required|string|max:255',
            'street_number'=> 'required|string|max:20',
            'city'         => 'required|string|max:100',
            'county'       => 'required|string|max:100',
            'postal_code'  => 'required|string|max:10',
        ];
    }
}

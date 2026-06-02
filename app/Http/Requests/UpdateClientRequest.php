<?php

namespace App\Http\Requests;

use App\Models\Client;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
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
        $client = Client::where('public_id', $this->route('public_id'))->firstOrFail();
        return [
            'first_name'          => 'sometimes|string|max:100',
            'last_name'           => 'sometimes|string|max:100',
            'national_id_number'  => 'sometimes|string|size:13|unique:clients,national_id_number,' . $client->id,
            'email'               => 'sometimes|email|unique:clients,email,' . $client->id,
            'phone'               => 'sometimes|string|max:20',
            'street'              => 'sometimes|string|max:255',
            'street_number'       => 'sometimes|string|max:20',
            'city'                => 'sometimes|string|max:100',
            'county'              => 'sometimes|string|max:100',
            'postal_code'         => 'sometimes|string|max:10',
        ];
    }
}

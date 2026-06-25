<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleYardsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'yard_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'province' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'dsd' => 'nullable|string|max:255',
            'yard_contact_no' => 'nullable|string|max:20',
            'contact_person' => 'nullable|string|max:255',
            'mobile_no' => 'nullable|string|max:20',
            'status' => 'nullable|boolean',
        ];
    }
}

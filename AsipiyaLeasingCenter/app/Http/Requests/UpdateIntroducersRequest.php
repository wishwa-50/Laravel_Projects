<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIntroducersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'introducer_type' => 'required|in:Individual,Agency',
            'name' => 'required|string|max:255',
            'registration_no' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'primary_contact' => 'nullable|string|max:20',
            'secondary_contact' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'commission_rate' => 'nullable|numeric',
            'bank_details' => 'nullable|string',
            'remarks' => 'nullable|string',
            'status' => 'nullable|boolean',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeizerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seizer_type' => 'required|in:Company,Personal',
            'company_name' => 'nullable|string|max:255',
            'company_registration' => 'nullable|string|max:255',
            'company_contact_no' => 'nullable|string|max:20',
            'NIC' => 'nullable|string|max:20',
            'seizer_contact_no' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'remarks' => 'nullable|string',
            'status' => 'nullable|boolean',
        ];
    }
}

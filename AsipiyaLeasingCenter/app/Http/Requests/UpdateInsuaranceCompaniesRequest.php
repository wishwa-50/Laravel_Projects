<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInsuaranceCompaniesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_code' => 'nullable|string|max:255',
            'company_name' => 'required|string|max:255',
            'head_office_address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'contact_person2' => 'nullable|string|max:255',
            'contact_person2_mobile' => 'nullable|string|max:20',
            'contact_person2_email' => 'nullable|email|max:255',
            'commision_rate' => 'nullable|numeric|between:0,100',
            'bank_account_no' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
        ];
    }
}

<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'logo' => 'nullable|string',
            'title' => 'nullable|string|max:255|not_regex:/[\w\.-]+@[\w\.-]+\.\w+/|not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            'description' => 'nullable|string|max:255',
            'copyright' => 'nullable|string|max:255',
            'contact_no' => 'nullable|numeric|digits_between:9,10',
            'currency' => 'nullable|string|max:255',
            'symbol' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'address_2' => 'nullable|string|max:255',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

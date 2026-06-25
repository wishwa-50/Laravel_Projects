<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'bank_code' => 'required|unique:banks,bank_code|numeric',
            'bank_name' => 'required',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['bank_code'] = 'required';
        } else {
            $rules['bank_code'] = 'required|unique:banks,bank_code';
        }
        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoanChargesTypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'loan_charge' => [
                'required',
                'regex:/^[A-Za-z0-9\s]+$/',
                'unique:loan_charges_types'
            ],
            'visible_product.*' => [
                'required'
            ],
        ];
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['loan_charge'] = 'required|regex:/^[A-Za-z0-9\s]+$/|max:50|unique:loan_charges_types,loan_charge,' . $this->route('loan_charges_type');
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

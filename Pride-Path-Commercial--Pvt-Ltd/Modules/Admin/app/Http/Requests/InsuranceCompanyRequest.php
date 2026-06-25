<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InsuranceCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'company_name' => 'required|unique:insurance_companies,company_name',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['company_name'] = 'required|unique:insurance_companies,company_name,' . $this->route('pawning_category');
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

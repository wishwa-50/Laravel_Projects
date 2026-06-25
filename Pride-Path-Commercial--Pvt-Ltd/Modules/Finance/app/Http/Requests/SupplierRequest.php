<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'name' => 'required',
            'pv_nic_no' => 'required|unique:finance_suppliers,pv_nic_no',
            'address' => 'required',
            'gl_id' => 'required',
            'contact_no' => 'required|min:10|max:10|regex:/^\d{10}$/',
            'e_mail' => 'required|unique:finance_suppliers,e_mail|email',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['pv_nic_no'] = 'required';
            $rules['e_mail'] = 'required|email';
        } else {
            $rules['pv_nic_no'] = 'required|unique:finance_suppliers,pv_nic_no';
            $rules['e_mail'] = 'required|unique:finance_suppliers,e_mail|email';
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

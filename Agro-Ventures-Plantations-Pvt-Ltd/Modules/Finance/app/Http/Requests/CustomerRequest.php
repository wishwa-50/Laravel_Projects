<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'name' => 'required',
            'type' => 'required',
            'address' => 'required',
            'gl_id' => 'required',
            'contact_no' => 'required|min:10|max:10|regex:/^\d{10}$/',
            'e_mail' => [
                'required',                
                Rule::unique('finance_customers', 'e_mail')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                }),
                'email'
            ],
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['e_mail'] = [
                'required',                
                // Rule::unique('finance_customers', 'e_mail')->where(function ($query) {
                //     return $query->whereNull('deleted_at');
                // }),
                'email'
            ];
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

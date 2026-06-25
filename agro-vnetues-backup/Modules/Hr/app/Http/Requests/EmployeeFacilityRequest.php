<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeFacilityRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('employee_facility');
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                Rule::unique('employee_facilities')->whereNull('deleted_at')
            ],
            'code' => ['required', 'string', 'min:2', 'max:5', Rule::unique('employee_facilities')->whereNull('deleted_at')],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['name'] = [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                Rule::unique('employee_facilities')->whereNull('deleted_at')->ignore($id)
            ];
            $rules['code'] = ['required', 'string', 'min:2', 'max:5', Rule::unique('employee_facilities')->whereNull('deleted_at')->ignore($id)];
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

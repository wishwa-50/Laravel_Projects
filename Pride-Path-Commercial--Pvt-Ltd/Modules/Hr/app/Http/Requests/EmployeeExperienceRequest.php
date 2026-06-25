<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeExperienceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('experience');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'company_name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            ],
            'position' => [
                'nullable',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            ],
            'company_address' => [
                'nullable',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            ],
            'working_duration' => ['nullable', 'string', 'max:20'],
        ];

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

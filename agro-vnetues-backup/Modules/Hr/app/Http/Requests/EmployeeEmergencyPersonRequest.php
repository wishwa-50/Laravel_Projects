<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeEmergencyPersonRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('emergency_person');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            ],
            'relationship_id' => ['required', 'not_in:0', 'exists:relationships,id'],
            'mobile_no' => ['required', 'digits:10'],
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

<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeFacilitateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('facilitate');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'facilitate_id' => ['required', 'not_in:0', 'exists:employee_facilities,id', Rule::unique('employee_facilitates')->where('employee_id', $this->employee_id)->whereNull('deleted_at')],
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

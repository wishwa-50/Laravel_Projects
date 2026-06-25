<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\EmployeeSalary;

class EmployeeSalaryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $salaryId = $this->route('salary');

        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'salary_type_id' => ['required', 'not_in:0', 'exists:salary_types,id'],
            'total_salary' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'epf_etf_liable' => ['nullable', 'boolean'],
            'compulsory_attendance_days' => ['nullable', 'numeric'],
            'attendance_allowance_per_day' => ['nullable', 'numeric'],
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

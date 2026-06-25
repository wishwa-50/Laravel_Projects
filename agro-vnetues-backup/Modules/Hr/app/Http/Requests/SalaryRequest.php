<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalaryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $salary = $this->route('salary');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'month' => ['required', 'integer', 'max:12'],
            'year' => ['required', 'integer', 'max:9999'],
            'basic_salary' => ['required', 'numeric', 'gte:0'],
            'working_hours' => ['required', 'numeric', 'gte:0'],
            'work_hours' => ['required', 'numeric', 'gte:0'],
            'epf_contribution_employee' => ['required', 'numeric', 'gte:0'],
            'epf_contribution_employer' => ['required', 'numeric', 'gte:0'],
            'etf_contribution_employer' => ['required', 'numeric', 'gte:0'],
            'no_pay' => ['required', 'numeric', 'gte:0'],
            'loan' => ['nullable', 'numeric', 'gte:0'],
            'overtime_pay' => ['nullable', 'numeric', 'gte:0'],
            'bonus' => ['nullable', 'numeric', 'gte:0'],
            'holiday_pay' => ['nullable', 'numeric', 'gte:0'],
            'leave_deduction' => ['nullable', 'numeric', 'gte:0'],
            'attendance_penalty' => ['nullable', 'numeric', 'gte:0'],
            'gross_salary' => ['required', 'numeric', 'gte:0'],
            'net_salary' => ['required', 'numeric', 'gte:0'],
            'final_salary' => ['required', 'numeric', 'gte:0'],
            'status' => ['required', 'in:paid,process'],
            'paid_types' => ['required_if:status,paid', 'nullable', 'in:cash,bank'],
            'pay_date' => ['required_if:status,paid', 'nullable', 'date'],

            'fixedAdditions' => 'array',
            'fixedAdditions.*.type_id' => 'required|integer',
            'fixedAdditions.*.label' => 'required|string',
            'fixedAdditions.*.value' => 'required|numeric',

            'variableAdditions' => 'array',
            'variableAdditions.*.type_id' => 'required|integer',
            'variableAdditions.*.label' => 'required|string',
            'variableAdditions.*.value' => 'required|numeric',

            'fixedDeductions' => 'array',
            'fixedDeductions.*.type_id' => 'required|integer',
            'fixedDeductions.*.label' => 'required|string',
            'fixedDeductions.*.value' => 'required|numeric',

            'variableDeductions' => 'array',
            'variableDeductions.*.type_id' => 'required|integer',
            'variableDeductions.*.label' => 'required|string',
            'variableDeductions.*.value' => 'required|numeric',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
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

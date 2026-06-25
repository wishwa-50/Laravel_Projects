<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\EmployeeSalaryDeduction;

class EmployeeSalaryDeductionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $salaryDeductionId = $this->route('salary_deduction'); 

        $rules = [
            'employee_id' => [ 'required', 'not_in:0', 'exists:employees,id'],
            'salary_deduction_type_id' => [
                'required',
                'not_in:0',
                'exists:salary_additions,id',
                function ($attribute, $value, $fail) use ($salaryDeductionId) {
                    $exists = EmployeeSalaryDeduction::where('employee_id', $this->employee_id)
                        ->where('salary_deduction_type_id', $this->salary_deduction_type_id)
                        ->when($salaryDeductionId, function ($query) use ($salaryDeductionId) {
                            return $query->where('id', '<>', $salaryDeductionId->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('The combination of employee and salary deduction type already exists.');
                    }
                },
            ],
            'amount' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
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

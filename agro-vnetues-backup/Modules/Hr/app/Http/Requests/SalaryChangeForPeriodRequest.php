<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\SalaryChangeForPeriod;

class SalaryChangeForPeriodRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $salaryChange = $this->route('salary_changes_for_the_period');
        return [
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'employee_id' => [
                'required', 
                'not_in:0', 
                'exists:employees,id',
                function ($attribute, $value, $fail) use ($salaryChange) {
                    $salaryChanges = SalaryChangeForPeriod::where('employee_id', $value)
                        ->where('company_id', $this->company_id)
                        ->where('year', $this->year)
                        ->where('month', $this->month)
                        ->where('id', '!=', $salaryChange?->id)
                        ->first();
                    if ($salaryChanges) {
                        $fail('Employee already has a salary change for this period.');
                    }
                }
            ],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowance_per_day' => ['nullable', 'numeric', 'min:0'],
            'salary_additions' => ['array', function ($attribute, $value, $fail) {
                $ids = [];
                foreach ($value as $addition) {
                    if (in_array($addition['salary_addition_id'], $ids)) {
                        $fail('Same salary addition is not allowed.');
                    }
                    $ids[] = $addition['salary_addition_id'];
                }
            }],
            'salary_additions.*.salary_addition_id' => ['nullable', 'integer', 'exists:salary_additions,id'],
            'salary_additions.*.addition_amount' => ['required_if:salary_additions.*.salary_addition_id,!,,', 'numeric', 'min:0'],
            'salary_deductions' => ['array', function ($attribute, $value, $fail) {
                $ids = [];
                foreach ($value as $deduction) {
                    if (in_array($deduction['salary_deduction_id'], $ids)) {
                        $fail('The same salary deduction is not allowed.');
                    }
                    $ids[] = $deduction['salary_deduction_id'];
                }
            }],
            'salary_deductions.*.salary_deduction_id' => ['nullable', 'integer', 'exists:salary_additions,id'],
            'salary_deductions.*.deduction_amount' => ['required_if:salary_deductions.*.salary_deduction_id,!,,', 'numeric', 'min:0'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

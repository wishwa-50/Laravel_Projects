<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\EmployeeSalaryAddition;

class EmployeeSalaryAdditionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $salaryAdditionId = $this->route('salary_addition'); 

        $rules = [
            'employee_id' => [ 'required', 'not_in:0', 'exists:employees,id'],
            'salary_addition_type_id' => [
                'required',
                'not_in:0',
                'exists:salary_additions,id',
                function ($attribute, $value, $fail) use ($salaryAdditionId) {
                    $exists = EmployeeSalaryAddition::where('employee_id', $this->employee_id)
                        ->where('salary_addition_type_id', $this->salary_addition_type_id)
                        ->when($salaryAdditionId, function ($query) use ($salaryAdditionId) {
                            return $query->where('id', '<>', $salaryAdditionId->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('The combination of employee and salary addition type already exists.');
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

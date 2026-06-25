<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\LeaveAllocation;

class LeaveAllocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $allocation = $this->route('allocation');
        $rules = [
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'leave_type_ids.*' => ['required', 'not_in:0', 'exists:leave_types,id'],
            'year' => ['required'],
            'leave_counts.*' => ['nullable', 'numeric', 'min:0'],
        ];


        $rules['employee_id'] = [
            'required',
            'not_in:0',
            'exists:employees,id',
            function ($attribute, $value, $fail) {
                $exists = LeaveAllocation::where('employee_id', $this->employee_id)
                    ->where('year', $this->year)
                    ->exists();

                if ($exists) {
                    $fail('The employee for this year leave allocation is already exists.');
                }
            },
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['employee_id'] = $allocation ? [
                'required',
                'not_in:0',
                'exists:employees,id',
                function ($attribute, $value, $fail) use ($allocation) {
                    $exists = LeaveAllocation::where('employee_id', $this->employee_id)
                        ->where('year', $this->year)
                        ->when($allocation, function ($query) use ($allocation) {
                            return $query->where('id', '<>', $allocation->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('The combination of employee with company leave allocation is already exists.');
                    }
                },
            ] : ['required', 'not_in:0', 'exists:employees,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'leave_counts.*.numeric' => 'The leave count must be a number.',
            'leave_counts.*.min' => 'The leave count must not minus.',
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

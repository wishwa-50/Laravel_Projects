<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\LeaveApplication;

class LeaveApplicationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $application = $this->route('application');
        $rules = [
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'leave_type_id' => ['required', 'not_in:0', 'exists:leave_types,id'],
            'duration' => ['required'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date'],
            'apply_date' => ['required', 'date'],
            'covering_employee_id' => ['nullable', 'not_in:0', 'exists:employees,id', 'different:employee_id'],
            'reason' => ['nullable'],
        ];


        $rules['employee_id'] = [
            'required',
            'not_in:0',
            'exists:employees,id',
            function ($attribute, $value, $fail) {
                $exists = LeaveApplication::where('employee_id', $this->employee_id)
                    ->where('from_date', $this->from_date)
                    ->where('to_date', $this->to_date)
                    ->exists();

                if ($exists) {
                    $fail('The employee for this date leave application is already exists.');
                }
            },
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['employee_id'] = $application ? [
                'required',
                'not_in:0',
                'exists:employees,id',
                function ($attribute, $value, $fail) use ($application) {
                    $exists = LeaveApplication::where('employee_id', $this->employee_id)
                        ->where('from_date', $this->from_date)
                        ->where('to_date', $this->to_date)
                        ->when($application, function ($query) use ($application) {
                            return $query->where('id', '<>', $application->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('The employee for this date leave application is already exists.');
                    }
                },
            ] : ['required', 'not_in:0', 'exists:employees,id'];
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

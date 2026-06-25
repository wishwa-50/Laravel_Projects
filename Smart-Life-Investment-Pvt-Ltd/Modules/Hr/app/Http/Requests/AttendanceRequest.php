<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\Attendance;

class AttendanceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $attendance = $this->route('attendance');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'sign_in_time' => ['nullable', 'string'],
            'sign_out_time' => [
                'nullable',
                'string', 
                function ($attribute, $value, $fail) {
                    if (!$value || !$this->sign_in_time || !$this->start_date || !$this->end_date) {
                        return;
                    }
            
                    try {
                        $signIn = new \DateTime("{$this->start_date} {$this->sign_in_time}");
                        $signOut = new \DateTime("{$this->end_date} {$value}");
            
                        if ($signOut <= $signIn) {
                            $fail('The sign out time must be after the sign in time, considering the start and end dates.');
                        }
                    } catch (\Exception $e) {
                        $fail('Invalid date or time format for sign in/out.');
                    }
                },
            ],
            'place_id' => ['required', 'not_in:0'],
            'comment' => ['nullable', 'string', 'max:255'],
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'start_date' => [
                'required',
                'date',
                function ($attribute, $value, $fail) use ($attendance) {
                    $exists = Attendance::where('employee_id', $this->employee_id)
                        ->where('start_date', $this->start_date)
                        ->when($attendance, function ($query) use ($attendance) {
                            return $query->where('id', '<>', $attendance->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('This employee attendance date has already exists.');
                    }
                },
            ],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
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

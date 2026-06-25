<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Carbon\Carbon;

class ShiftRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('shift');

        $nameRule = [
            'required',
            'string',
            'max:255',
            'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
            'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            Rule::unique('shifts')->whereNull('deleted_at'),
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $nameRule[5] = Rule::unique('shifts')->whereNull('deleted_at')->ignore($id);
        }

        return [
            'name' => $nameRule,
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'schedule' => ['required', 'array'],
            'schedule.*.start_time' => ['nullable', 'required_with:schedule.*.end_time,schedule.*.ot_hours', 'string'],
            'schedule.*.end_time' => [
                'nullable',
                'required_with:schedule.*.start_time,schedule.*.ot_hours',
                'string',
            ],
            'schedule.*.ot_hours' => ['nullable', 'numeric'],
            'type' => ['required', 'in:1,2'],
        ];
    }

    /**
     * Configure the validator instance for conditional time comparison.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $type = $this->input('type');
            $schedules = $this->input('schedule', []);

            foreach ($schedules as $index => $schedule) {
                $start = $schedule['start_time'] ?? null;
                $end = $schedule['end_time'] ?? null;

                if (!$start || !$end) {
                    continue;
                }

                try {
                    $startTime = Carbon::parse($start);
                    $endTime = Carbon::parse($end);
                } catch (\Exception $e) {
                    $validator->errors()->add("schedule.$index.end_time", 'Invalid time format.');
                    continue;
                }

                if ($type == 1 && $endTime->lt($startTime)) {
                    $validator->errors()->add("schedule.$index.end_time", 'End time must be after or equal to start time.');
                }

                if ($type == 2 && $endTime->gt($startTime)) {
                    $validator->errors()->add("schedule.$index.end_time", 'End time must be before or equal to start time.');
                }
            }
        });
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'schedule.*.start_time.required_with' => 'This field is required.',
            'schedule.*.end_time.required_with' => 'This field is required.',
            'schedule.*.ot_hours.numeric' => 'This must be a number.',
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

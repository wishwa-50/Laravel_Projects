<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\HolidayCalendar;

class HolidayCalendarRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $holiday_calendar = $this->route('holiday_calendar');
        $rules = [
            'holiday_name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                function ($attribute, $value, $fail) use ($holiday_calendar) {
                    $exists = HolidayCalendar::where('holiday_name', $this->holiday_name)
                        ->where('from_date', $this->from_date)
                        ->when($holiday_calendar, function ($query) use ($holiday_calendar) {
                            return $query->where('id', '<>', $holiday_calendar->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('The combination of holiday_name with company leave holiday_calendar is already exists.');
                    }
                }
            ],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date'],
            'holiday_type_id' => ['required', 'not_in:0', 'exists:holiday_types,id'],
            // 'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['holiday_name'] = $holiday_calendar ? [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($holiday_calendar) {
                    $exists = HolidayCalendar::where('holiday_name', $this->holiday_name)
                        ->where('from_date', $this->from_date)
                        ->when($holiday_calendar, function ($query) use ($holiday_calendar) {
                            return $query->where('id', '<>', $holiday_calendar->id);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('The combination of holiday_name with company leave holiday_calendar is already exists.');
                    }
                },
            ] : ['required', 'string', 'max:255'];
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

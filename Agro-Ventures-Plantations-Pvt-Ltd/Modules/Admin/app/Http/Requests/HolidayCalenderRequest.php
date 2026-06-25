<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Admin\app\Models\HolidayCalender;

class HolidayCalenderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        return [
            // 'holiday_date' => ['required', 'date','unique:holiday_calenders,holiday_date'],
            'holiday_date' => ['required', 'date', function ($attribute, $value, $fail) {
                $query = HolidayCalender::where('holiday_date', $value);
                if ($this->route('holiday_calendar')) {
                    $query->where('id', '!=', $this->route('holiday_calendar'));
                }
                if ($query->exists()) {
                    $fail('The holiday date has already been taken.');
                }
            }],
            'type' => ['required', 'string'],
            'all_branch_and_product' => ['required_if:type,all'],
            'product' => ['required_if:type,product', 'nullable', 'not_in:0'],
            'branch_id' => ['required_if:type,branch', 'nullable', 'not_in:0', 'exists:branches,id'],
        ];
    }
    public function messages()
    {
        return [
            'holiday_date.unique' => 'Already set holiday for this date',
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

<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RescheduledInterviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'id' => 'required|exists:interviews,id',
            'old_interview_date' => 'required|date',
            'old_interview_time' => 'required|date_format:H:i',
            'old_interview_location' => 'required|string',
            'rescheduled_date' => 'required|date',
            'rescheduled_time' => 'required|date_format:H:i',
            'rescheduled_location' => 'required|string',
            'rescheduled_remarks' => 'nullable|string',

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

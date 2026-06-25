<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;

class InterviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $interview = $this->route('interview');
        $rules = [
            'applied_candidate_id' => ['required', 'not_in:0', 'unique:interviews,applied_candidate_id'],
            'interview_date' => ['required', 'date'],
            'interview_time' => ['required'],
            'interview_location' => ['required', 'string', 'max:255'],
            'interview_type_id' => ['required', 'not_in:0', 'exists:interview_types,id'],
            'interview_remarks' => ['nullable', 'string', 'max:255'],
            'interviewers' => ['required', 'array'],
            'interviewers.*' => ['required', 'not_in:0', 'exists:employees,id'],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['applied_candidate_id'] = $interview ? ['required', 'not_in:0', 'unique:interviews,applied_candidate_id,' . $interview->id] : ['required', 'not_in:0', 'unique:interviews,applied_candidate_id'];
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

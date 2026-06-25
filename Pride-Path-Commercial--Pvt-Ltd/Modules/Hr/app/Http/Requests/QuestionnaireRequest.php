<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionnaireRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $questionnaire = $this->route('questionnaire');
        $rules = [
            'vacancy_id' => ['required', 'not_in:0', 'exists:vacancies,id'],
            'question' => ['required', 'string'],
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

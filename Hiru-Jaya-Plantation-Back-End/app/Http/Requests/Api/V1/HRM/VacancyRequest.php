<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;

class VacancyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $vacancy = $this->route('vacancy');
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            ],
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'description' => ['required', 'string'],
            'required_skills' => ['required', 'string'],
            'qualification' => ['required', 'string'],
            'location_id' => ['required', 'not_in:0', 'exists:locations,id'],
            'image' => ['nullable', 'string'],
            'image_name' => ['nullable', 'string'],
            'closing_date' => ['required', 'date'],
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

<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppliedCandidateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('applied_candidate');
        $rules = [
            'vacancy_id' => ['required', 'exists:vacancies,id'],
            'name' => [ 'required', 'string', 'max:255', 'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', 'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/'],
            'nic' => [
                'required',
                'string',
                'min:10',
                'max:12',
                'regex:/^\d{9}[ VvXx]?$|^\d{12}$/',
                Rule::unique('applied_candidates')->whereNull('deleted_at')
            ],
            'phone_no' => [
                'required',
                'string',
                'min:10',
                'max:12',
                'regex:/^(?:\+\d{11}|0\d{9})$/',
                Rule::unique('applied_candidates')->whereNull('deleted_at')
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('applied_candidates')->whereNull('deleted_at')
            ],
            'address' => ['required', 'string', 'max:255'],
            'cv' => ['required', 'string'],
            'cv_name' => ['required', 'string'],
            'cover_letter' => ['required', 'string'],
            'cover_letter_name' => ['required', 'string'],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['nic'] = [
                'required',
                'string',
                'min:10',
                'max:12',
                'regex:/^\d{9}[ VvXx]?$|^\d{12}$/',
                Rule::unique('applied_candidates')->whereNull('deleted_at')->ignore($id)
            ];
            $rules['phone_no'] = [
                'required',
                'string',
                'min:10',
                'max:12',
                'regex:/^\+value?\d{10}$/',
                Rule::unique('applied_candidates')->whereNull('deleted_at')->ignore($id)
            ];
            $rules['email'] = [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('applied_candidates')->whereNull('deleted_at')->ignore($id)
            ];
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

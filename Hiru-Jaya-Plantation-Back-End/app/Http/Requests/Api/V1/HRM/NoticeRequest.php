<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NoticeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $notice = $this->route('notice');
        $rules = [
            'title' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', // Restrict email addresses
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/', // Restrict URLs
                Rule::unique('notices')->where(function ($query) {
                    return $query->where('company_id', $this->company_id)
                        ->where('publish_date', $this->publish_date);
                }),
            ],
            'file' => ['required', 'string'],
            'publish_date' => ['required', 'date'],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['title'] = [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                Rule::unique('notices')->where(function ($query) use ($notice) {
                    return $query->where('company_id', $this->company_id)
                        ->where('publish_date', $this->publish_date)
                        ->where('id', '<>', $notice->id);
                }),
            ];
            $rules['file'] = ['nullable', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'The title must be unique for the given company and publish date.',
            'title.not_regex' => 'The title should not contain email addresses or URLs.',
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

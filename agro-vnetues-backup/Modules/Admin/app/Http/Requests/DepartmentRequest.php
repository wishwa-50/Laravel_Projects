<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('department');
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                Rule::unique('departments')->whereNull('deleted_at')
            ],
            'code' => ['required', 'string', 'min:2', 'max:5', Rule::unique('departments')->whereNull('deleted_at')],
            'company_id' => ['required', 'not_in:0', 'exists:companies,id']
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['name'] = [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                Rule::unique('departments')->whereNot('id', $id)->whereNull('deleted_at')
            ];
            $rules['code'] = ['required', 'string', 'min:2', 'max:5', Rule::unique('departments')->whereNot('id', $id)->whereNull('deleted_at')];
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

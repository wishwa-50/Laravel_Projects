<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Hr\app\Models\SalaryType;

class SalaryTypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $salary_type = $this->route('salary_type');
        $rules = [
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
        ];

        $rules['name'] = [
            'required',
            'string',
            'max:255',
            'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', // Restrict email addresses
            'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/', // Restrict URLs
            function ($attribute, $value, $fail) {
                $exists = SalaryType::where('name', $this->name)
                    ->where('company_id', $this->company_id)
                    ->exists();

                if ($exists) {
                    $fail('The salary type is already exists for this company.');
                }
            },
        ];


        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['name'] = [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                function ($attribute, $value, $fail) use ($salary_type) {
                    $exists = SalaryType::where('name', $this->name)
                        ->where('company_id', $this->company_id)
                        ->when($salary_type, function ($query) use ($salary_type) {
                            return $query->where('id', '<>', $salary_type->id);
                        })
                        ->exists();
    
                    if ($exists) {
                        $fail('The salary type is already exists for this company.');
                    }
                },
            ];;
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.not_regex' => 'The name field must not contain email addresses or URLs.',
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

<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EducationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $educationId = $this->route('education');
        $rules =  [
            'education'=>['required','string'],
        ];
        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['education'][] = Rule::unique('education')->ignore($educationId);
        } else {
            $rules['education'][] = 'unique:education,education';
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

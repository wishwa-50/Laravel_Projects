<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusinessCategoriesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $categoryId = $this->route('business_categories');
        $rules = [
            'category'=>['required','regex:/^[A-Za-z0-9 ]+$/'],
        ];
        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['category'][] = Rule::unique('business_categories')->ignore($categoryId);
        } else {
            $rules['category'][] = 'unique:business_categories';
        }
        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Main Sector is required..!',
            'category.regex' => 'The Main Sector may only contain letters, numbers, and spaces.',
            'category.unique' => 'The Main Sector must be unique.',
        ];
    }
    public function authorize(): bool
    {
        return true;
    }
}

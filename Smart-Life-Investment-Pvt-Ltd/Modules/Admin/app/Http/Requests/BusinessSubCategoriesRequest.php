<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusinessSubCategoriesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $subCategoryId = $this->route('business_sub_category');
        $rules = [
            'category_id' => ['required'],
            'sub_category' => ['required', 'string', 'regex:/^[A-Za-z0-9 ]+$/'],
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['sub_category'][] = Rule::unique('business_sub_categories')->ignore($subCategoryId);
        } else {
            $rules['sub_category'][] = 'unique:business_sub_categories';
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Main Sector is required.',
            'sub_category.required' => 'Sub Sector is required.',
            'sub_category.string' => 'Sub Sector must be a string.',
            'sub_category.regex' => 'Sub Sector may only contain letters, numbers, and spaces.',
            'sub_category.unique' => 'Sub Sector must be unique.',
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

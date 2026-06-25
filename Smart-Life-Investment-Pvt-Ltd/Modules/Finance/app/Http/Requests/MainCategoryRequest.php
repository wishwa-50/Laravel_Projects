<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MainCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'main_category_type' => 'required',
            'main_category_name' => 'required|unique:finance_main_categorys,name'

        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['main_category_name'] = 'required';
        } else {
            $rules['main_category_name'] = 'required|unique:finance_main_categorys,name';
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

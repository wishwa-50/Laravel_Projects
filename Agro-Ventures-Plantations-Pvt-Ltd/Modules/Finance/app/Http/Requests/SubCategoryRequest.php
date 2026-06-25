<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'main_category' => 'required',
            'sub_category_name' => 'required|unique:finance_sub_categorys,name'

        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['sub_category_name'] = 'required';
        } else {
            $rules['sub_category_name'] = 'required|unique:finance_sub_categorys,name';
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

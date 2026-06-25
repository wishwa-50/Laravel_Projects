<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PawningSubCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'code' => 'required|string|max:10|unique:pawning_sub_categories,code',
            'name' => 'required|string|max:250',
            'pawning_category_id' => 'required',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['code'] = 'required|string|max:10|unique:pawning_sub_categories,code,' . $this->route('pawning_sub_category');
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

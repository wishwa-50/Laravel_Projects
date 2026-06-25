<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FinanceCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('category');
        $rules= [
            'sub_category' => 'required',
            'category_name' => ['required', Rule::unique('finance_categories', 'name')->whereNull('deleted_at')],
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['category_name'] = ['required', Rule::unique('finance_categories', 'name')->whereNull('deleted_at')->ignore($id)];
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

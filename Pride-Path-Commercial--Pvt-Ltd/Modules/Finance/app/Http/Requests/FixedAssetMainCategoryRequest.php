<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FixedAssetMainCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'main_category_name' => [
                'required',
                Rule::unique('finance_fixed_asset_main', 'name')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })            ],
            'disposal_controller' => 'required|exists:finance_charts_of_accounts,id',
            'disposal_income' => 'required|exists:finance_charts_of_accounts,id',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {

        } else {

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

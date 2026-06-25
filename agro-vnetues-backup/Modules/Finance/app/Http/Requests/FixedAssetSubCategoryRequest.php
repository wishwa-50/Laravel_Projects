<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FixedAssetSubCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('fixed_asset_sub');
        $rules= [
            'main_category' => 'required|exists:finance_fixed_asset_main,id',
            'sub_category_name' => [
                'required',
                Rule::unique('finance_fixed_asset_sub', 'name')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })            
            ],
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['sub_category_name'] = Rule::unique('finance_fixed_asset_sub', 'name')->where(function ($query) use($id) {
                return $query->whereNull('deleted_at')->whereNot('id', $id);
            });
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

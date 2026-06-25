<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FixedAssetRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'name' => [
                'required',
                Rule::unique('finance_fixed_asset', 'name')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })            
            ],
            'sub_category_id' => 'required|exists:finance_fixed_asset_sub,id',
            'qty' => 'required|numeric',
            'cost_amount' => 'required|numeric',
            'purchase_date' => 'required|date',
            'depreciation_method' => 'required',
            'life_time' => 'required|numeric',
            'depreciation_amount' => 'required|numeric',
            'gl_cost_id' => 'required|exists:finance_charts_of_accounts,id',
            'depreciation_id' => 'required|exists:finance_charts_of_accounts,id',
            'accumilated_depreciation_id' => 'required|exists:finance_charts_of_accounts,id',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['name'] = [
                'required',
                Rule::unique('finance_fixed_asset', 'name')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })->ignore($this->route('fixed_asset'))
            ];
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

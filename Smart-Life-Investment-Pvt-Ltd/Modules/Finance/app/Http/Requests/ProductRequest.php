<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'product_name' => 'required',
            'product_code' => 'required|unique:finance_products,product_code',
            'product_type' => 'required',
            'cost_amount' => 'required|numeric',
            'sales_amount' => 'required|numeric',
            'minimum_qty' => 'required|numeric',
            'unit_type' => 'required',
            'inventory_gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'cogs_gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'sales_gl_id' => 'required|exists:finance_charts_of_accounts,id',
        ];

        if ($this->product_type == '4') {
            $rules['sales_amount'] = 'nullable';
            $rules['minimum_qty'] = 'nullable';
            $rules['unit_type'] = 'nullable';
            $rules['cogs_gl_id'] = 'nullable';
            $rules['sales_gl_id'] = 'nullable';
        }

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['product_code'] = 'required|unique:finance_products,product_code,' . $this->route('product');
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

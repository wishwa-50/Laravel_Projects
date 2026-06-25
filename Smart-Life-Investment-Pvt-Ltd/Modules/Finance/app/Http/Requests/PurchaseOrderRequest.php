<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseOrderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'po_no' => ['required','string','max:255', Rule::unique('finance_purchase_orders_header')->whereNull('deleted_at')],
            'po_date' => 'required|date',
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'delivery_address' => 'required|string|max:255',
            'delivery_date' => 'required|date',
            'terms_of_payment_id' => 'required|exists:finance_terms_of_payments,id',
            'currency' => 'required|string|max:255',
            'shipping_method_id' => 'required|exists:finance_shipping_methods,id',
            'tax_rate' => 'nullable|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'shipping_cost' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'item.*' => [
                'required',
                'exists:finance_products,id',
                function ($attribute, $value, $fail) {
                    $items = $this->input('item', []);
                    if (count($items) !== count(array_unique($items))) {
                        $fail('The items must not contain duplicates.');
                    }
                },
            ],
            'description.*' => 'required|string|max:255',
            'qty.*' => 'required|numeric|min:1',
            'amount.*' => 'required|numeric',
            'gross_amount.*' => 'required|numeric|min:0',
            'tax_amount.*' => 'nullable|numeric',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['po_no'] = ['required','string','max:255', Rule::unique('finance_purchase_orders_header')->ignore($this->route('purchase_order'))->whereNull('deleted_at')];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'item.*.required' => 'Type field is required for each entry.',
            'item.*.exists' => 'Invalid item selected.',
            'description.*.required' => 'Description field is required for each entry.',
            'description.*.string' => 'Description must be a string.',
            'description.*.max' => 'Description must not exceed 255 characters.',
            'amount.*.required' => 'Amount field is required for each entry.',
            'amount.*.numeric' => 'Amount must be a number.',
            'qty.*.required' => 'Qty field is required for each entry.',
            'qty.*.numeric' => 'Qty must be a number.',
            'qty.*.min' => 'Qty should grater than 0.',
            'gross_amount.*.required' => 'Gross Amount field is required for each entry.',
            'gross_amount.*.numeric' => 'Gross Amount must be a number.',
            'gross_amount.*.min' => 'Gross Amount Can\'t be minus',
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

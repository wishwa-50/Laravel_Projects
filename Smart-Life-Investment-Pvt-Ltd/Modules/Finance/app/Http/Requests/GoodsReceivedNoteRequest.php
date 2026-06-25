<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GoodsReceivedNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            // 'branch_id' => 'required|exists:branches,id',
            'grn_no' => [
                'required',
                Rule::unique('finance_goods_received_note_header', 'grn_no')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })
            ],
            'grn_date' => 'required|date',
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'po_id' => 'required|exists:finance_purchase_orders_header,id',
            'bill_no' => [
                'required',
                Rule::unique('finance_goods_received_note_header', 'bill_no')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })
            ],
            'tax_rate' => 'nullable|numeric',
            'reference' => 'required',
            'total_cost' => 'required|numeric',
            'shipping_cost' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'tax_gl_id' => ['nullable', 'exists:finance_charts_of_accounts,id', Rule::requiredIf($this->input('tax') > 0)],
            'shipping_gl_id' => ['nullable', 'exists:finance_charts_of_accounts,id', Rule::requiredIf($this->input('shipping_cost') > 0)],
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
            'amount.*' => 'required|numeric',
            'qty.*' => 'required|numeric|min:1',
            'gross_amount.*' => 'required|numeric|min:0',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['grn_no'] = [
                'required',
                Rule::unique('finance_goods_received_note_header', 'grn_no')->where(function ($query) {
                    return $query->whereNull('deleted_at')->whereNot('id', $this->route('goods_received_note'));
                })
            ];
            $rules['bill_no'] = [
                'required',
                Rule::unique('finance_goods_received_note_header', 'bill_no')->where(function ($query) {
                    return $query->whereNull('deleted_at')->whereNot('id', $this->route('goods_received_note'));
                })
            ];
            $rules['po_id'] = 'nullable';
        } else {
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'po_id.required' => 'Purchase Order field is required.',
            'item.*.required' => 'Type field is required for each entry.',
            'amount.*.required' => 'Amount field is required for each entry.',
            'amount.*.numeric' => 'Amount must be a number.',
            'qty.*.required' => 'Qty field is required for each entry.',
            'qty.*.numeric' => 'Qty must be a number.',
            'qty.*.min' => 'Qty should grater than 0.',
            'gross_amount.*.required' => 'Gross Amount field is required for each entry.',
            'gross_amount.*.numeric' => 'Gross Amount must be a number.',
            'gross_amount.*.min' => 'Gross Amount can\'t be minus.',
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

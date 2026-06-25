<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GoodsReturnNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'bill_no' => [
                'required',
                Rule::unique('finance_goods_return_note_header', 'bill_no')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })
            ],
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'grn_should_return' => 'required|exists:finance_goods_received_note_header,id',
            // 'gl_account_credit' => 'required|exists:finance_charts_of_accounts,id',
            'tax_rate' => 'nullable|numeric',
            'reference' => 'required',
            // 'reason' => 'required',
            'total_cost' => 'required|numeric',
            'tax' => 'nullable|numeric',
            'total_amount' => 'required|numeric',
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
            'tax_amount.*' => 'nullable|numeric|min:0',
            // 'serial_no.*' => 'required',
            'reason_id.*' => 'required|exists:finance_reason_categories,id',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['bill_no'] = [
                'required',
                Rule::unique('finance_goods_return_note_header', 'bill_no')->where(function ($query) {
                    return $query->whereNull('deleted_at')->whereNot('id', $this->route('goods_return_note'));
                })
            ];
        } else {
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'item.*.required' => 'Type field is required for each entry.',
            'amount.*.required' => 'Amount field is required for each entry.',
            'amount.*.numeric' => 'Amount must be a number.',
            'qty.*.required' => 'Qty field is required for each entry.',
            'qty.*.numeric' => 'Qty must be a number.',
            'qty.*.min' => 'Qty should grater than 0.',
            'gross_amount.*.required' => 'Gross Amount field is required for each entry.',
            'gross_amount.*.numeric' => 'Gross Amount must be a number.',
            'gross_amount.*.min' => 'Gross Amount can\'t be minus.',
            'serial_no.*.required' => 'Serial No is required for each entry.',
            'reason_id.*.required' => 'Reason is required for each entry.',
            'reason_id.*.exists' => 'Reason is not valid.',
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

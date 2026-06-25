<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockAdjustInRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'type' => 'required',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'reference' => 'required',
            'supplier_id' => 'required|exists:finance_suppliers,id',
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
            'qty.*' => 'required|numeric',
            'gross_amount.*' => 'required|numeric',
            // 'serial_no.*' => 'required',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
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
            'gross_amount.*.min' => 'Gross Amount Can\'t be minus',
            'serial_no.*.required' => 'Serial No is required for each entry.',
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

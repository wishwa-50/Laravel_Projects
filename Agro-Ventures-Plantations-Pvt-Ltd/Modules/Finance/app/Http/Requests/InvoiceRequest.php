<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'invoice_no' => 'required|string|max:255|unique:finance_invoices,invoice_no',
            'invoice_date' => 'required|date',
            'customer_id' => 'required|exists:finance_customers,id',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'created_by' => 'required|exists:users,id',
            'due_date' => 'required|date',
            'tax_rate' => 'nullable|numeric|min:0',
            'total_fee' => 'required|numeric|min:0',
            'shipping_fee' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',

            'item.*' => [
                'required',
                'exists:finance_products,id',
                function ($attribute, $value, $fail) {
                    $items = $this->input('item', []);
                    if (count($items) !== count(array_unique($items))) {
                        $fail('The items must not contain duplicates.');
                    }
                }
            ],
            'description.*' => 'required|string|max:255',
            'qty.*' => 'required|numeric|min:1',
            'amount.*' => 'required|numeric',
            'gross_amount.*' => 'required|numeric|min:0',
            'tax_amount.*' => 'nullable|numeric',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['invoice_no'] = 'required|string|max:255|unique:finance_invoices,invoice_no,' . $this->route('invoice');
        }

        return $rules;
    }
}

<?php

namespace Modules\Finance\app\Http\Requests;

use App\Rules\DifferentBranches;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GoodsTransferNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'from_branch' => 'required|exists:branches,id',
            'to_branch' => ['required', 'exists:branches,id', new DifferentBranches],
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'item.*' => 'required|exists:finance_products,id',
            'amount.*' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
                function ($attribute, $value, $fail) {
                    $items = $this->input('item', []);
                    $amounts = $this->input('amount', []);
                    $combined = [];
                    foreach ($items as $index => $item) {
                        $key = $item . '-' . ($amounts[$index] ?? '');
                        if (isset($combined[$key])) {
                            $fail("The combination of item and amount must not be duplicated.");
                        }
                        $combined[$key] = true;
                    }
                },
            ],
            'qty.*' => 'required|numeric|min:1',
            'gross_amount.*' => 'required|numeric|min:0|max:999999999999.99',
            'serial_no.*' => 'required',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'from_branch_id.*.required' => 'From Branch field is required for each entry.',
            'to_branch_id.*.required' => 'To Branch field is required for each entry.',
            'item.*.required' => 'Type field is required for each entry.',
            'amount.*.required' => 'Amount field is required for each entry.',
            'amount.*.numeric' => 'Amount must be a number.',
            'qty.*.required' => 'Qty field is required for each entry.',
            'qty.*.numeric' => 'Qty must be a number.',
            'qty.*.min' => 'Qty should grater than 0.',
            'gross_amount.*.required' => 'Gross Amount field is required for each entry.',
            'gross_amount.*.numeric' => 'Gross Amount must be a number.',
            'gross_amount.*.min' => 'Gross Amount can\'t be minus.',
            'serial_no.*.required' => 'Serial No is required for each entry.'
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

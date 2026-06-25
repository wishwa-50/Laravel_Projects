<?php

namespace Modules\Finance\app\Http\Requests;

use App\Rules\UniqueVoucherNo;
use Illuminate\Foundation\Http\FormRequest;

class SupplierPaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            // 'voucher_no' => ['required', new UniqueVoucherNo()],
            'voucher_no' => 'required|string|max:255|unique:finance_supplier_payments,voucher_no',
            'bank_id' => 'nullable|exists:banks,id',
            'bank_account_id' => 'nullable|required_with:bank_id|exists:bank_accounts,id',
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'payment_method' => 'required',
            'cheque_id' => 'nullable|exists:cheque_book_registries,id',
            'cheque_print_name' => 'nullable|string|max:255',
            'fund_transfer_to' => 'nullable|string|max:255',
            'total_due_amount' => 'required|numeric',
            'total_balance' => 'required|numeric',
            'total_paid' => 'required|numeric',
            'description' => 'required|string|max:255',
            // 'amount' => 'required|numeric',
        ];

        if ($this->input('payment_method') == 3) {
            $rules['cheque_id'] = 'required|exists:cheque_book_registries,id';
            $rules['cheque_print_name'] = 'required';
        }

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['voucher_no'] = 'required|string|max:255|unique:finance_supplier_payments,voucher_no,' . $this->route('supplier_payment');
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

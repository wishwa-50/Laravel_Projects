<?php

namespace Modules\Finance\app\Http\Requests;

use App\Rules\UniqueVoucherNo;
use Illuminate\Foundation\Http\FormRequest;

class SupplierAdvancePaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'voucher_no' => ['required', new UniqueVoucherNo()],
            'bank_id' => 'required|exists:banks,id',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'payment_method' => 'required',
            'cheque_id' => 'required|exists:cheque_book_registries,id',
            'cheque_print_name' => 'required',
            'amount' => 'required|numeric',
        ];

        if ($this->input('payment_method') == 3) {
            $rules['cheque_id'] = 'required|exists:cheque_book_registries,id';
            $rules['cheque_print_name'] = 'required';
        } else {
            $rules['cheque_id'] = 'nullable';
            $rules['cheque_print_name'] = 'nullable';
        }

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {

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

<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduledPaymentListRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        
        $rules = [
            'payment_amount' => 'required|numeric',
            'payment_method' => 'required|in:cash,cheque,fund_transfer,card',
            'bank_id' => 'nullable|exists:banks,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'cheque_id' => 'nullable|exists:cheque_book_registries,id',
            'cheque_print_name' => 'nullable|string|max:255',
            'fund_transfer_to' => 'nullable|string|max:255',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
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

<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\MatchTotalAmounts;

class GroupLoanBulkPaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rule = [
            'payment_type.*' => ['required_with:payment_amount.*'],
            'confirm_cashier_amount.*' => ['required_with:payment_amount.*'],
            'confirm_cashier_total_amount' => ['required', new IntegerOrFloat],
            'accounts.*' => ['required_if:payment_type.*,transfer','required_if:payment_type.*,cheque'],
            'cheque_no.*' => ['required_if:payment_type.*,cheque'],
        ];
        return $rule;
    }

    public function messages()
    {
        return [
            'payment_type.*.required_with' => 'Payment type is required when a payment is selected..',
            'selected_app_payments.*.required' => 'Each selected payment is required.',
            'confirm_cashier_amount.*.required_with' => 'Cashier amount is required when a payment is selected.',
            'confirm_cashier_total_amount.required' => 'The cashier total amount is required.',
            'confirm_cashier_total_amount.integer_or_float' => 'The cashier total amount must be an integer or a float.',
            'accounts.*.required_if' => 'The accounts field is required when the payment type is transfer or cheque.',
            'cheque_no.*.required_if' => 'The cheque_no field is required when the payment type is cheque_no.',
        ];
    }

}

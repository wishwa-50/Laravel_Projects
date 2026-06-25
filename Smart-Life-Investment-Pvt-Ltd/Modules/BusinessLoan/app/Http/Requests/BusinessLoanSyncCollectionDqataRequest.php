<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\MatchTotalAmounts;

class BusinessLoanSyncCollectionDqataRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'total_selected_amount' => ['required', new IntegerOrFloat],
            'confirm_cashier_amount.*' => ['required_with:selected_app_payments.*'],
            'confirm_cashier_total_amount' => ['required', new IntegerOrFloat,new MatchTotalAmounts],
        ];
    }

    public function messages()
    {
        return [
            'selected_app_payments.*.required' => 'Each selected payment is required.',
            'total_selected_amount.required' => 'The total selected amount is required.',
            'total_selected_amount.integer_or_float' => 'The total selected amount must be an integer or a float.',
            'confirm_cashier_amount.*.required_with' => 'Cashier amount is required when a payment is selected.',
            'confirm_cashier_total_amount.required' => 'The cashier total amount is required.',
            'confirm_cashier_total_amount.integer_or_float' => 'The cashier total amount must be an integer or a float.',
            'total_selected_amount.match_total_amounts' => 'The total selected amount must match the cashier total amount.',
        ];
    }
}

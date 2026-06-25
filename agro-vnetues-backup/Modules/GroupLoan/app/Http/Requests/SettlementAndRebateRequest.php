<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class SettlementAndRebateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'facility_code' => ['required', new GroupLoanFacilityValidCode],
            'facility_amount' => ['required', new IntegerOrFloat],
            'facility_code' => ['required'],
            'granting_date' => ['required'],
            'nic' => ['required'],
            'customer_name' => ['required'],
            'intrest_rate' => ['required', new IntegerOrFloat],
            'interest_amount' => ['required', new IntegerOrFloat],
            'period' => ['required', new IntegerOrFloat],
            'installment_amount' => ['required', new IntegerOrFloat],
            'request_remark' => ['required'],
            'due_count' => ['required', new IntegerOrFloat],
            'total_paid_amount' => ['required', new IntegerOrFloat],
            'total_paid_capital' => ['required', new IntegerOrFloat],
            'total_paid_interest' => ['required', new IntegerOrFloat],
            'total_paid_default' => ['required', new IntegerOrFloat],
            'total_areas' => ['required', new IntegerOrFloat],
            'loan_balance_amount' => ['required', new IntegerOrFloat],
            'future_interest' => ['required', new IntegerOrFloat],
            'loan_status' => ['required'],
            'rebate' => ['required', new IntegerOrFloat],
            'deduction_amount' => ['required', new IntegerOrFloat],
            'new_loan_balance' => ['required', new IntegerOrFloat],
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

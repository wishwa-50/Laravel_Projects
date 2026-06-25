<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\NIC;
use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class GroupLoanRescheduleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'facility_code' => ['required', new GroupLoanFacilityValidCode],
            'nic' => ['required', new NIC],
            'customer_name' => 'required|string',
            'facility_amount' => ['required', new IntegerOrFloat],
            'granting_date' => ['required'],
            'interest_rate' => ['required', new IntegerOrFloat],
            'interest_amount' => ['required', new IntegerOrFloat],
            'period' => ['required', new IntegerOrFloat],
            'product' => ['required'],
            'repayment_type' => ['required'],
            'due_count' => ['required', new IntegerOrFloat],
            'installment' => ['required', new IntegerOrFloat],
            'total_paid' => ['required', new IntegerOrFloat],
            'paid_capital' => ['required', new IntegerOrFloat],
            'paid_interest' => ['required', new IntegerOrFloat],
            'paid_default' => ['required', new IntegerOrFloat],
            'areas_amount' => ['required', new IntegerOrFloat],
            'balance_amount' => ['required', new IntegerOrFloat],
            'facility_status' => ['required'],
            'schedule_facility_amount' => ['required', new IntegerOrFloat],
            're_schedule_period_id' => ['required', new IntegerOrFloat],
            're_schedule_rate' => ['required', new IntegerOrFloat],
            'schedule_facility_installment' => ['required', new IntegerOrFloat],
            'future_capital' => ['required', new IntegerOrFloat],
            'future_interest' => ['required', new IntegerOrFloat],
            'no_of_installments' => ['required', new IntegerOrFloat],
            'request_remark' => ['required'],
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

<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use App\Rules\ValidCustomerCode;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class GroupLoanPaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'facility_code' => [
                'required' . $this->id, new GroupLoanFacilityValidCode
            ],
            'paid_amount' => ['required', new IntegerOrFloat],
            'payment_type' => ['required'],
            'bank_id' => ['required_if:payment_type,cheque'],
            'cheque_no' => ['required_if:payment_type,cheque'],
            'cheque_date' => ['required_if:payment_type,cheque'],
            'deposit_bank_id' => ['required_if:payment_type,transfer'],
            'deposit_date' => ['required_if:payment_type,transfer'],
            'reference_no' => ['required_if:payment_type,transfer'],
            'name' => ['required'],
            'facility_amount' => ['required', new IntegerOrFloat],
            'current_balance' => ['required', new IntegerOrFloat],
            'installment' => ['required', new IntegerOrFloat],
            'nic' => ['required'],
        ];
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

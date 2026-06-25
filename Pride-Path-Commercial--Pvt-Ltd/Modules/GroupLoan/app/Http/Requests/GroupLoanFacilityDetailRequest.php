<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use App\Rules\ValidCustomerCode;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class GroupLoanFacilityDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'facility_type'=> 'required',
            'facility_code' => [
                'required',
                'unique:group_loan_facility_details,facility_code,' . $this->id,
                new GroupLoanFacilityValidCode
            ],
            'customer_code' => ['required' . $this->id, new ValidCustomerCode],
            'product_id' => 'required',
            'repayment_type' => 'required',
            'period' => 'required',
            'facility_amount' => ['required', new IntegerOrFloat],
            'interest_rate' => ['required', new IntegerOrFloat],
            'total_interest_amount' => ['required', new IntegerOrFloat],
            'no_installment' => ['required', new IntegerOrFloat],
            'installment' => ['required', new IntegerOrFloat],
            'bank_id' => ['nullable'], // Allow bank_id to be empty
            'branch_id' => ['required_with:bank_id'],
            'bank_account_no' => ['required_with:bank_id'],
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

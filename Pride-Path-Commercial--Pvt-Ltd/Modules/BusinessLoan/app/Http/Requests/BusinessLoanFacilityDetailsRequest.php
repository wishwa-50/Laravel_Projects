<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use App\Rules\ValidCustomerCode;
use Illuminate\Foundation\Http\FormRequest;
use Modules\BusinessLoan\app\Rules\BusinessLoanFacilityValidCode;

class BusinessLoanFacilityDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'facility_code' => [
                'required',
                'unique:group_loan_facility_details,facility_code,' . $this->id,
                new BusinessLoanFacilityValidCode
            ],
            'customer_code'=>['required' .$this->id, new ValidCustomerCode],
            'product_id'=>'required',
            'repayment_type'=>'required',
            'period'=>'required',
            'facility_amount'=>['required', new IntegerOrFloat],
            'interest_rate'=>['required', new IntegerOrFloat],
            'total_interest_amount'=>['required', new IntegerOrFloat],
            'no_installment'=>['required', new IntegerOrFloat],
            'installment'=>['required', new IntegerOrFloat],
            'bank_id'=>['required'],
            'branch_id'=>['required'],
            'bank_account_no'=>['required'],
            'route_id' =>['required'],
            'inspection_date'=>['required'],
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

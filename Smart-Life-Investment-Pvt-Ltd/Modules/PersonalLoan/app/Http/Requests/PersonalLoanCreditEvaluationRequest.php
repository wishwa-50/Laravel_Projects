<?php

namespace Modules\PersonalLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use App\Rules\PhoneNumber;
use App\Rules\ValidCustomerCode;
use Illuminate\Foundation\Http\FormRequest;

class PersonalLoanCreditEvaluationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rule = [
            'customer_code' => ['required', new ValidCustomerCode],
            'facility_code' => 'required',
            'net_salary' => ['required', new IntegerOrFloat],
            'total_income' => ['required', new IntegerOrFloat],
            'other_income_total' => ['required', new IntegerOrFloat],
            'family_expenses' => ['required', new IntegerOrFloat],
            'total_credit_card' => ['required', new IntegerOrFloat],
            'total_existing_loan' => ['required', new IntegerOrFloat],
            'total_expenses' => ['required', new IntegerOrFloat],
            'total_monthly_expenses' => ['required', new IntegerOrFloat],
            'net_cash_in_hand' => ['required', new IntegerOrFloat],
            'total_monthly_income' => ['required', new IntegerOrFloat],
            'duration_of_business' => ['nullable', 'required_with:business_place_name', new IntegerOrFloat],
            'profit_of_business' => ['nullable', 'required_with:business_place_name', new IntegerOrFloat],
            'business_address' => ['required_with:business_place_name'],
            'business_category_id' => ['required_with:business_place_name'],
            'other_income_amount.*' => ['required_with:other_income_description.*'],
            'credit_limit.*' => ['required_with:bank_name.*'],
            'monthly_comitment.*' => ['required_with:bank_name.*'],
            'loan_amount.*' => ['required_with:company.*'],
            'installment.*' => ['required_with:company.*'],
            'other_ex_amount.*' => ['required_with:other_ex_reason.*'],
        ];

        if ($this->input('business_place_name')) {
            $rule['business_contact_no'] = ['required_with:business_place_name', 'regex:/^\+?\d{10,15}$/'];
        }
        return $rule;
    }

    public function messages()
    {
        return [
            'other_income_amount.*.required_with' => 'The other income amount field is required when other income description is present.',
            'credit_limit.*.required_with' => 'The credit limit field is required when the bank name is present.',
            'monthly_comitment.*.required_with' => 'The monthly commitment field is required when the bank name is present.',
            'loan_amount.*.required_with' => 'The loan amount field is required when the company is present.',
            'installment.*.required_with' => 'The installment field is required when the company is present.',
            'other_ex_amount.*.required_with' => 'The other expense amount field is required when the other expense reason is present.',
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

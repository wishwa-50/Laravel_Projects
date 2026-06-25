<?php

namespace Modules\PersonalLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\PersonalLoan\app\Rules\PersonalLoanFacilityValidCode;

class PersonalLoanFacilityChargeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'facility_code' => [
                'required' . $this->id, new PersonalLoanFacilityValidCode
            ],
            'paid_amount' => ['required', new IntegerOrFloat],
            'customer_code' => 'required',
            'name_with_initial' => 'required',
            'customer_nic' => 'required',
            'facility_amount' => ['required', new IntegerOrFloat],
            'charge_amount' => ['required', new IntegerOrFloat],
            'payment_type' => 'required'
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

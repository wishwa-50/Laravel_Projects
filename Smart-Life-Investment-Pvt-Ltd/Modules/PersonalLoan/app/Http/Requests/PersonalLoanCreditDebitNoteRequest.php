<?php

namespace Modules\PersonalLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\PersonalLoan\app\Rules\PersonalLoanFacilityValidCode;

class PersonalLoanCreditDebitNoteRequest extends FormRequest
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
            'name' => ['required'],
            'amount' => ['required', new IntegerOrFloat],
            'remark' => ['required'],
            'facility_amount' => ['required', new IntegerOrFloat],
            'nic' => ['required'],
            'facility_status' => ['required'],
            'transaction_category' => ['required'],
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

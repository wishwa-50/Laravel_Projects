<?php

namespace Modules\PersonalLoan\app\Http\Requests;

use App\Rules\NIC;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PersonalLoanFamilyDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'customer_id' => 'required' . $this->id,
            'spouse_nic' => [
                'required',
                'string',
                'max:12',
                'min:9',
                Rule::unique('personal_loan_family_details')->where(function ($query) {
                    return $query->where('customer_id', $this->customer_id);
                }),
                new NIC()],
            'spouse_name' => 'required',
            'relationship_id' => 'required',
            'no_of_family_members' => 'required',
            'mobile_no' => ['required', new PhoneNumber],
            'dob' => 'required|date',
            'no_of_dependents' => 'required',
            'education_id' => 'required',
            'occupation' => 'required',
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

<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use App\Rules\NIC;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanFamilyDetailsRequest extends FormRequest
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
                new NIC()],
            'spouse_name' => 'required',
            'relationship_id' => 'nullable',
            'no_of_family_members' => 'nullable',
            'mobile_no' => ['nullable', new PhoneNumber],
            'dob' => 'nullable|date',
            'no_of_dependents' => 'nullable',
            'education_id' => 'nullable',
            'occupation' => 'nullable',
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

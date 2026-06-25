<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\NIC;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class GroupLoanCustomerFamilyDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'customer_id' => 'required' . $this->id,
            'spouce_nic' => [
                'required',
                'string',
                'max:12',
                'min:9',
                new NIC()],
            'spouce_name' => 'required',
            'relationship_id' => 'required',
            'center_id' => 'required',
            'no_of_family_members' => 'required',
            'mobile_no' => ['required', new PhoneNumber],
            'dob' => 'required|date',
            'no_of_dependents' => 'required',
            'education' => 'required',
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

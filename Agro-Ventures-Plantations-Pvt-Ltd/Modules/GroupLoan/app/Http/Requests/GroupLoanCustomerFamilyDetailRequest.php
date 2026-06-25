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
            'spouse_nic' => [
                'required',
                'string',
                'max:12',
                'min:9',
                new NIC()],
            'spouse_name' => 'required|max:255',
            'relationship_id' => 'required',
            'center_id' => 'required',
            'no_of_family_members' => 'required|integer',
            'mobile_no' => ['required', new PhoneNumber],
            'dob' => 'required|date',
            'no_of_dependents' => 'required|integer',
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

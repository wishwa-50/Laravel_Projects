<?php

namespace Modules\Customer\app\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    $rules = [
        'nic' => [
            'required',
            'string',
            'max:12',
            'min:9',
            'regex:/^([0-9]{9}[VX]|[0-9]{12})$/',
            'unique:customers,nic,' . $this->id
        ],
        'district_id' => 'required',
        'branch_id' => 'required',
        'postal_code' => 'nullable|max:5',
        'title' => 'required',
        'full_name' => 'required|max:255',
        'name_with_initial' => 'required',
        'mobile_no' => ['required', 'unique:customers,mobile_no,' . $this->id, new PhoneNumber],
        'permanent_address' => 'required|max:255',
        'residential' => 'max:255',
        'gender' => 'required',
        'dob' => 'required',
        'marital_status' => 'required',
        'image' => 'image|mimes:jpeg,png,jpg|max:20000',
        'joining_date' => 'required',
        'religion' => 'required',
        'nationality' => 'required',
        'nic_frnt_image' => 'image|mimes:jpeg,png,jpg|max:20000',
        'nic_back_image' => 'image|mimes:jpeg,png,jpg|max:20000',
    ];

    if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
        $rules['nic'] = [
            'required',
            'unique:customers,nic,' . $this->route('customer'),
            'regex:/^([0-9]{9}[VX]|[0-9]{12})$/'
        ];
        $rules['mobile_no'] = [
            'required',
            'unique:customers,mobile_no,' . $this->route('customer'),
            new PhoneNumber
        ];
    }

    return $rules;
}


    public function messages()
    {
        return [
            'nic.required' => 'The NIC field is required.',
            'nic.string' => 'The NIC must be a valid string.',
            'nic.max' => 'The NIC must not be more than 12 characters.',
            'nic.min' => 'The NIC must be at least 9 characters.',
            'nic.unique' => 'This NIC is already registered.',
            'nic.regex' => 'The NIC format is invalid. It must be either 9 digits followed by "V" or "X" (e.g., 123456789V) or a 12-digit number (e.g., 200012345678).',
        ];
    }
}

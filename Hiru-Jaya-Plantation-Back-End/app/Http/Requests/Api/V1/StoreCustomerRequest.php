<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Titles;
use Illuminate\Validation\Rules\Enum;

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

        $customerId = $this->route('customer') ?? null;
        //dd($customerId);

        return [

            'title' => ['required', new Enum(Titles::class)],
            'full_name' => ['required', 'string', 'max:255'],
            'name_with_initials' => ['required', 'string', 'max:255'],
             'nic' => [
                'required',
                'string',
                'max:10',
                Rule::unique('customers', 'nic')->ignore($customerId),
            ],
             'passport' => [
                'required',
                'string',
                'max:10',
                Rule::unique('customers', 'passport')->ignore($customerId),
            ],
            'mobile_no' => [
                'required',
                'string',
                'max:10',
                Rule::unique('customers', 'mobile_no')->ignore($customerId),
            ],
            'landline' => [
                'required',
                'string',
                'max:10',
                Rule::unique('customers', 'landline')->ignore($customerId),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($customerId),
            ],

            'permanent_address' => ['nullable', 'string', 'max:500'],
            'residential_address' => ['nullable', 'string', 'max:500'],
            'province_id' => ['required', 'integer','exists:provinces,id'],
            'district_id' => ['required', 'integer','exists:districts,id'],
            'gnd' => ['required', 'integer','exists:gn_divisions,id'],
            'branch_id' => ['required', 'integer','exists:branches,id'],
            'remark' => ['required', 'string', 'max:255'],
            'customer_photo' => ['nullable', 'string'],
            'nic_front_photo' => ['required', 'string'],
            'nic_back_photo' => ['required', 'string'],

        ];
    }
}

<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ComissionMethods;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Titles;
use Illuminate\Validation\Rules\Enum;

class StoreSalesPersonRequest extends FormRequest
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

        $salesPersonId = $this->route('sales_person') ?? null;
        //dd($salesPersonId);

        return [

            'title' => ['required', new Enum(Titles::class)],
            'full_name' => ['required', 'string', 'max:255'],
            'name_with_initials' => ['required', 'string', 'max:255'],
             'nic' => [
                'required',
                'string',
                'max:10',
                Rule::unique('sales_persons', 'nic')->ignore($salesPersonId),
            ],
             'passport' => [
                'nullable',
                'string',
                'max:10',
                Rule::unique('sales_persons', 'passport')->ignore($salesPersonId),
            ],
            'mobile_no' => [
                'required',
                'string',
                'max:10',
                Rule::unique('sales_persons', 'mobile_no')->ignore($salesPersonId),
            ],
            'landline' => [
                'required',
                'string',
                'max:10',
                Rule::unique('sales_persons', 'landline')->ignore($salesPersonId),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('sales_persons', 'email')->ignore($salesPersonId),
            ],

            'permanent_address' => ['nullable', 'string', 'max:500'],
            'residential_address' => ['nullable', 'string', 'max:500'],
            'branch_id' => ['required', 'integer','exists:branches,id'],
            'reporting_sales_person_hierarchy_id' => ['nullable', 'integer', 'exists:sales_person_has_hierarchy,id'],
            'commision_method' => ['required',new Enum(ComissionMethods::class)],
            'commision_rate' => ['nullable', 'integer', 'max:100'],
            'commision_price' => ['nullable', 'integer'],
            'Remark' => ['required', 'string', 'max:255'],
            'sales_person_photo' => ['nullable', 'string'],
            'nic_front_photo' => ['required', 'string'],
            'nic_back_photo' => ['required', 'string'],

        ];
    }
}

<?php

namespace Modules\Pawning\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TempLoanRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nic'=>'required',
            'product_id'=>'required',
            'interest'=>'required',
            'period'=>'required',
            'category_id'=>'required',
            'type_id'=>'required',
            'condition_id'=>'required',
            'qty'=>'required',
            'actual_ct_of_gold'=>'required',
            'densimeter_ct_of_gold'=>'required',
            'max_value'=>'required',
            'remarks'=>'required',
            'sub_category_id'=>'required',
            'gross_Weight'=>'required',
            'net_Weight'=>'required',
            'qty' => ['required', 'regex:/^\d+(\.\d+)?$/', 'min:0'],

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

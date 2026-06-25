<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavingProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('saving_product');
        $rules = [

            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('saving_products', 'code')->whereNull('deleted_at')->ignore($id)
            ],
            'name' => [
                'required',
                'string',
                'max:250',
                Rule::unique('saving_products', 'name')->whereNull('deleted_at')->ignore($id)
            ],
            'minimum_balance' => [
                'required',
                'numeric',
                "min:0"
            ],
            'interest' => [
                'required',
                'numeric',
                'max:100',
                "min:0"
            ],
            'initial_deposit_amount' => [
                'required',
                'numeric',
                "min:0"
            ],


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

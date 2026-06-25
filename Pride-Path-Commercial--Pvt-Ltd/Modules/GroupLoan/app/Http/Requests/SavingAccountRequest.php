<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\NIC;
use Illuminate\Foundation\Http\FormRequest;

class SavingAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $id = $this->route('saving_product');
        $rules = [
            'customer_id' => ['required'],
            'nic' => [
                'required',
                new NIC,
            ],
            'full_name' => ['required'],
            'dob' => ['required'],
            'phone_number' => ['required'],
            'gender' => ['required'],
            'adress' => ['required'],
            'product_id' => ['required'],
            'account_type' => ['required'],
            'initial_deposit_amount' => [
                'required',
                'numeric',
                "min:0"
            ],
            'opening_date' => ['required'],
            'minimum_balance' => [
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

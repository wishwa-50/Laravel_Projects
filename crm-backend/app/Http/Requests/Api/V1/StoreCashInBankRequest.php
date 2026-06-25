<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\IntegerOrFloat;
use Illuminate\Validation\Rule;

class StoreCashInBankRequest extends FormRequest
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
        // $branchId = $this->route('branch') ?? null;

        return [
            'branch_id'=>'required',
            'cashier_id'=>'required',
            'date'=>'required',
            'cash_in_hand'=>['required', new IntegerOrFloat],
            'cash_banked'=>['required', new IntegerOrFloat],
            'bank_id' =>'required',
            'bank_account_id' =>'required'
        ];
    }
}

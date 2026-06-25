<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;

class CashInBankRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'branch'=>'required',
            'cashier_name'=>'required',
            'date'=>'required',
            'cash_in_hand'=>['required', new IntegerOrFloat],
            'cash_banked'=>['required', new IntegerOrFloat],
            'bank_id' =>'required',
            'bank_account_id' =>'required'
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

<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;

class ChequeBankRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'cheque_bank' => ['required', new IntegerOrFloat],
            // 'bank_id' =>['required'],
            // 'bank_account_id' =>['required'],
            'banked_time' =>['required'],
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

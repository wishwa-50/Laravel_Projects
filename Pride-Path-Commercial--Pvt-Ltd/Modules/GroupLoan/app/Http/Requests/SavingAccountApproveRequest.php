<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\NIC;
use Illuminate\Foundation\Http\FormRequest;

class SavingAccountApproveRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {


        $rules = [
            'cashier_id' => ['required', 'integer'], 
            'user_id' => ['required', 'integer'],    
            'approved_account_id' => ['required'],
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

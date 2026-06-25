<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeasingLoanActivationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
           'payment_type' => 'sometimes'
        ];
        switch ($this->input('payment_type')) {
            case 'banked':
            {
                $rules['bank_id'] = 'required|exists:banks,id';
                $rules['detail_id'] = 'required|exists:bank_accounts,id';
                $rules['reference'] = 'required|string';
                break;
            }
            case 'online_payment':
            {
                $rules['reference'] = 'required|string';
                break;
            }
        }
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

<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCashierDelimitationRequest extends FormRequest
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
        // $bankId = $this->route('bank') ?? null;
        return [
            'count.*' => ['required'],
            'cash_blance.*' => ['required'],
            'value.*' => ['required'],
            'total_payments' => ['required'],
            'total_cash_in_hand' => ['required'],
        ];
    }
}

<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreCashRegisterRequest extends FormRequest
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
           'branch_id' => 'required',
            'cashier_id' => 'required',
            'cash_in_hand' =>'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'cheque_in_hand' =>'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date' => [
                'required',
                'date',
                Rule::unique('cash_registers')->where(function ($query) {
                    return $query->where('user_id', Auth::id())->where('status', 1);
                }),],
        ];
    }
}

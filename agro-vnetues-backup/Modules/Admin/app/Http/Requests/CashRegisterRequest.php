<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CashRegisterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'branch' => 'required',
            'cashier_id' => 'required',
            'cash_in_hand' =>'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date' => [
                'required',
                'date',
                Rule::unique('cash_registers')->where(function ($query) {
                    return $query->where('user_id', Auth::id())->where('status', 1);
                }),],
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

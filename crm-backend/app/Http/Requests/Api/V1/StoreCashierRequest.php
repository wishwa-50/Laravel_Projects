<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCashierRequest extends FormRequest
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
        $cashierId = $this->route('cashier') ?? null;
        return [
            'name' => [
                'required',
                Rule::unique('cashiers')
                    ->where('branch_id', $this->branch_id)
                    ->ignore($cashierId),
            ],
            'branch_id' => 'required',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'user_ids' => 'required|array',
            'user_id.*' => 'exists:users,id',
        ];
    }
}

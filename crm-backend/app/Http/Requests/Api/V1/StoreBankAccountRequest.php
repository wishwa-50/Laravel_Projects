<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\BankAccountType;

class StoreBankAccountRequest extends FormRequest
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

        $bankaccountId = $this->route('bankaccount') ?? null;


        return [
            'bank_id' => ['required', 'integer', 'max:25', 'exists:banks,id'],
            'bank_code' => ['required', 'string', 'max:25'],
            'bank_branch_id' => ['required', 'integer', 'max:25', 'exists:bank_branches,id'],
            'bank_branch_code' => ['required', 'string', 'max:25'],
            'account_type' => [
                'required',
                'string',
                Rule::in(array_map(fn($c) => $c->value, BankAccountType::cases())),
            ],
            'account_number' => [
                'required',
                'string',
                'max:25',
                Rule::unique('bank_accounts', 'account_number')->ignore($bankaccountId)
            ],
        ];
    }
}

<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\IntegerOrFloat;
use Illuminate\Validation\Rule;

class StoreChequeBankRequest extends FormRequest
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
            'cheques' => ['required', 'array', 'min:1'],
            'bank_id' => [
                'required',
                'integer',
                Rule::exists('banks', 'id'),
            ],
            'bank_account_id' => [
                'required',
                'integer',
                Rule::exists('bank_accounts', 'id'),
            ],
            'cheques.*' => [
                'required',
                'integer',
                Rule::exists('payment_collection_cheques', 'id'),
            ],
        ];
    }
}

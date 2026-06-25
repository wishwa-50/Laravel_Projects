<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePolicyRequest extends FormRequest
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
        $policyId = $this->route('policy') ?? null;
        return [
            'policy_code' => ['required', 'string', 'max:255'],
            'proposal_id' => ['required', 'exists:proposals,id'],
            // 'code' => [
            //     'required',
            //     'string',
            //     'max:10',
            //     Rule::unique('branches', 'code')->ignore($policyId),
            // ],
        ];
    }
}

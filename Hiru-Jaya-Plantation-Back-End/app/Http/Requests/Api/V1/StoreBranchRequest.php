<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBranchRequest extends FormRequest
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
        $branchId = $this->route('branch') ?? null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('branches', 'code')->ignore($branchId),
            ],
            'telephone' => [
                'nullable',
                'string',
                'max:10',
                Rule::unique('branches', 'telephone')->ignore($branchId),
            ],
            'branch_manager_id' => ['nullable', 'integer', 'exists:branch_managers,id'],
        ];
    }
}

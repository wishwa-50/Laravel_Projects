<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CashierRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $cashierId = $this->route('cashier'); // Get the ID for updating

        return [
            'name' => [
                'required',
                Rule::unique('cashiers')
                    ->where('branch_id', $this->branch_id)
                    ->ignore($cashierId), // Ignore current record when updating
            ],
            'branch_id' => 'required',
            'user_id' => 'required|array', // Ensure it's an array
            'user_id.*' => 'exists:users,id', // Validate each user ID exists in the users table
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

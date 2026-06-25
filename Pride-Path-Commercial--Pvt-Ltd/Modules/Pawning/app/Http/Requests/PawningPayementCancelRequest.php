<?php

namespace Modules\Pawning\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PawningPayementCancelRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'id' => 'required|exists:pawning_loan_transactions,id',
            'reason' => 'required|string|max:500',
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

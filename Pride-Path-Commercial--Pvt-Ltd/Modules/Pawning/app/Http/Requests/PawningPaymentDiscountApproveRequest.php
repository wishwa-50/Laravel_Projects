<?php

namespace Modules\Pawning\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PawningPaymentDiscountApproveRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'id' => 'required',
            'comment' => 'required',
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

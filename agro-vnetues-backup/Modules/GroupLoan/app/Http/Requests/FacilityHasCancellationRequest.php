<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacilityHasCancellationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'request_remark' => ['required']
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

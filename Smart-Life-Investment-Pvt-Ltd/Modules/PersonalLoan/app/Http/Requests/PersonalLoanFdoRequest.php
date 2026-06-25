<?php

namespace Modules\PersonalLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonalLoanFdoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'route_id' => 'required',
            'fdo_id' => 'required',
            'branch' => 'required',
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

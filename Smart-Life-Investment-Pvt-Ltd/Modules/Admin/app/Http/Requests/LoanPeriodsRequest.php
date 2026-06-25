<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\UniqueWith;
use Illuminate\Foundation\Http\FormRequest;

class LoanPeriodsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'period'=>['required', 'numeric'],
            'type'=>['required','not_in:0'],
            'visible_product.*'=>['required'],
        ];

        return $rules;
    }


    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

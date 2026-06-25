<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTargetedSkipRequest extends FormRequest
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
        return [
            'skip_reason' => 'required|string|max:255',
            'skip_scope' => 'required|string|in:branch,center,route,product,individual,all',
            'target_selection' => 'required_unless:skip_scope,all|string|nullable',
            'skip_logic' => 'required|string|in:installment,day',
            'target_skip_date' => 'required|date',
        ];
    }
}

<?php

namespace Modules\Pawning\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

         $rules = [
            'name' => 'required|string|unique:products,name',
            'period_id.*' => 'required',
            'advance_amount.*' => ['required', new IntegerOrFloat],
            'interest_rate.*' => ['required', new IntegerOrFloat],
            'over_due_rate.*'=>['required', new IntegerOrFloat],
            'over_due_rate.*'=>['required', new IntegerOrFloat],
            'value.*' => [
                'required_with:charjes_id.*',
                new IntegerOrFloat
            ],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['name'] = 'required|string|unique:products,name,' . $this->route('pawning_product');
        }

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

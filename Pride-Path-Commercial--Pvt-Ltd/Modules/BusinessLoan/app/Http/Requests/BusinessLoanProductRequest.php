<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'product_name' => 'required|string|unique:business_loan_products,product_name',
            'period_id.*' => 'required',
            'lower_range.*' => ['required', new IntegerOrFloat],
            'upper_range.*' => ['required', new IntegerOrFloat],
            'interest_rate.*'=>['required', new IntegerOrFloat],
            'over_due_rate.*'=>['required', new IntegerOrFloat],
            'value.*' =>['required_with:charjes_id.*','max:255', new IntegerOrFloat],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['product_name'] = 'required|string|unique:business_loan_products,product_name,'.$this->route('bl_product');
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

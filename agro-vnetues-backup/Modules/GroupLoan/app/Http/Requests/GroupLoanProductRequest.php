<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;

class GroupLoanProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {


        $rules = [
            'product_name' => 'required|string|max:255|unique:group_loan_products,product_name',
            'cycle_no' => 'required|integer',
            'period_id.*' => 'required',
            'lower_range.*' => ['required', new IntegerOrFloat],
            'upper_range.*' => ['required', new IntegerOrFloat],
            'interest_rate.*'=>['required', new IntegerOrFloat],
            'over_due_rate.*'=>['required', new IntegerOrFloat],
            'value.*' => [
                'required_with:charjes_id.*',
                'integer'
            ],
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['product_name'] = 'required|string|unique:group_loan_products,product_name,' . $this->route('product');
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

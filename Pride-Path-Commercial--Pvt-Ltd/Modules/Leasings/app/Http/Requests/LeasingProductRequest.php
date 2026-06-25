<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeasingProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'product_name' => 'required|string|unique:leasing_products,product_name',
            'period_id.*' => 'required|exists:loan_periods,id',
            'lower_range.*' => 'required_with:period_id.*|numeric|min:0',
            'upper_range.*' => 'required_with:period_id.*|numeric|min:0|gte:lower_range.*',
            'interest_rate.*' => 'required_with:period_id.*|numeric|min:0',
            'over_due_rate.*' => 'required_with:period_id.*|numeric|min:0',
            'over_due_rate2.*' => 'required_with:period_id.*|numeric|min:0',
            'charges_id.*' => 'required|exists:loan_charges_types,id',
            'value.*' => 'required_with:charges_id.*|numeric|min:0',
            'value_type_0' => 'required_with:charges_id.*|in:rate,amount',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['product_name'] = 'required|string|unique:leasing_products,product_name,' . $this->route('leasing_product');
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'product_name.required' => 'The product name field is required.',
            'period_id.*.required' => 'The period field is required.',
            'period_id.*.exists' => 'The selected period is invalid.',
            'lower_range.*.required_with' => 'The lower range field is required when a period is selected.',
            'lower_range.*.numeric' => 'The lower range field must be a number.',
            'lower_range.*.min' => 'The lower range must be at least 0.',
            'upper_range.*.required_with' => 'The upper range field is required when a period is selected.',
            'upper_range.*.numeric' => 'The upper range field must be a number.',
            'upper_range.*.min' => 'The upper range must be at least 0.',
            'upper_range.*.gte' => 'The upper range must be greater than or equal to the lower range.',
            'interest_rate.*.required_with' => 'The interest rate field is required when a period is selected.',
            'interest_rate.*.numeric' => 'The interest rate field must be a number.',
            'interest_rate.*.min' => 'The interest rate must be at least 0.',
            'over_due_rate.*.required_with' => 'The overdue rate field is required when a period is selected.',
            'over_due_rate.*.numeric' => 'The overdue rate field must be a number.',
            'over_due_rate.*.min' => 'The overdue rate must be at least 0.',
            'charges_id.*.required' => 'The charges type field is required.',
            'charges_id.*.exists' => 'The selected charges type is invalid.',
            'value.*.required_with' => 'The value field is required when a charge type is selected.',
            'value.*.numeric' => 'The value field must be a number.',
            'value.*.min' => 'The value must be at least 0.',
            'value_type_0.required_with' => 'The value type field is required when a charge type is selected.',
            'value_type_0.in' => 'The value type must be either rate or amount.',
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

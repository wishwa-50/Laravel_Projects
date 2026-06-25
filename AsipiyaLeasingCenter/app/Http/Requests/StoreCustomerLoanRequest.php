<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        if (!$this->has('branch_id')) {
            $this->merge([
                'branch_id' => session('branch_id')
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'loan_type' => 'required|in:individual,group',
            'customer_id' => 'required|exists:customers,id',
            'route_id' => 'required|exists:routes,id',
            'product_id' => 'required|exists:products,id',
            'product_item_id' => 'nullable|exists:product_has_items,id',
            'loan_amount' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'loan_period' => 'required|numeric|min:1',
            'collection_period' => 'required|numeric|min:1',
            'first_collection_date' => 'required|date',
            'collection_day' => 'nullable|string',
            'branch_id' => 'nullable',

            // New Fields
            'bank_account_id' => 'nullable', // or relevant table
            'group_id' => 'nullable|exists:groups,id',
            'center_id' => 'nullable|exists:centers,id',

            // Officers
            'lending_officer_id' => 'nullable', // Validadte exists:users,id if needed
            'collecting_officer_id' => 'nullable', // check users table?

            // Guarantors (Dynamic Array)
            'guarantors' => 'nullable|array',
            'guarantors.*.customer_id' => 'nullable|exists:customers,id',
            'guarantors.*.type' => 'required_with:guarantors.*.customer_id|string',

            // Documents
            'loan_documents' => 'nullable|array',
            'loan_documents.*' => 'file|mimes:jpeg,png,pdf|max:2048',
            'guarantor_documents' => 'nullable|array',
            'guarantor_documents.*' => 'file|mimes:jpeg,png,pdf|max:2048',
            'nic_doc' => 'nullable|file|mimes:jpeg,png,pdf|max:2048',
            'br_doc' => 'nullable|file|mimes:jpeg,png,pdf|max:2048',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $itemId = $this->input('product_item_id');
            if ($itemId) {
                $item = \App\Models\ProductHasItem::find($itemId);
                if ($item && $item->required_guarantee_count > 0) {
                    $guarantors = collect($this->input('guarantors', []))->filter(function ($g) {
                        return !empty($g['customer_id']);
                    });

                    if ($guarantors->count() < $item->required_guarantee_count) {
                        $validator->errors()->add('guarantors', "At least {$item->required_guarantee_count} guarantor(s) are required for this product item.");
                    }
                }
            }
        });
    }
}

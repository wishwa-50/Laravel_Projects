<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FixedAssetDisposalRequest extends FormRequest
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
        $rules = [
            'fixed_asset_id' => [
                'required',
                Rule::unique('finance_fixed_asset_disposals', 'fixed_asset_id')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })
            ],
            'disposal_date' => 'required|date',
            'sold_gl_id' => 'nullable|required_if:disposal_type,sold',
            'donation_expense_gl_id' => 'nullable|required_if:disposal_type,donated',
            'loss_on_disposal_gl_id' => 'nullable|required_if:disposal_type,write_off',
            'disposal_amount' => 'required|numeric',
            'disposal_type' => 'required',
            'disposal_reason' => 'required',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['fixed_asset_id'] = [
                'required',
                Rule::unique('finance_fixed_asset_disposals', 'fixed_asset_id')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })->ignore($this->route('fixed_asset_disposal')),
            ];
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'sold_gl_id.required_if' => 'The sold gl id field is required when disposal type is sold.',
            'donation_expense_gl_id.required_if' => 'The donation expense gl id field is required when disposal type is donated.',
            'loss_on_disposal_gl_id.required_if' => 'The loss on disposal gl id field is required when disposal type is write off.',
        ];
    }
}

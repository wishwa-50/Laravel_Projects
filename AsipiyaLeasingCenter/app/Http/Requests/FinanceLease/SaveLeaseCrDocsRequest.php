<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseCrDocsRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'cr_document_url'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // Supported types and max 5MB
            'docs'                 => 'nullable|array',
            'docs.*.document_type' => 'required_with:docs',
            'docs.*.document_name' => 'required_with:docs',
        ]);
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuppliersRequest extends FormRequest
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
        $supplierId = $this->route('supplier') ?? $this->route('suppliers');

        return [
            'name' => 'required|string|max:255',
            'nic' => "required|string|max:20|unique:suppliers,nic,{$supplierId}",
            'contact_no' => "required|string|max:20|unique:suppliers,contact_no,{$supplierId}",
            'address' => 'nullable|string|max:500',
            'longitude' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'occupation' => 'nullable|string|max:255',
            'income' => 'nullable|numeric',
            'name_in_cheque' => 'nullable|string|max:255',
        ];
    }
}

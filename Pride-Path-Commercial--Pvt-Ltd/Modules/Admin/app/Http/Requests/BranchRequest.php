<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BranchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $branchId = $this->route('branch');

        $rules = [
            'province_id' => 'required|integer|exists:provinces,id',
            'district_id' => 'required|integer|exists:districts,id',
            'city_id' => 'required|integer|exists:cities,id',
            'code' => ['required', 'string', 'max:255'],
            'branch_number' => ['required', 'integer', 'max:999'],
            'name' => ['required','string','max:255'],
            'contact_no' => ['required', 'string', new PhoneNumber()],
            // 'branch_manager_id' => 'required|integer|exists:users,id',
            'address' => 'required|string|max:500',
            'longitude' => 'nullable|numeric|between:-180,180',
            'latitude' => 'nullable|numeric|between:-90,90',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['code'][] = Rule::unique('branches')->ignore($branchId);
        } else {
            $rules['code'][] = 'unique:branches';
            $rules['contact_no'][] = 'unique:branches';
            $rules['name'][] = 'unique:branches';
        }
        return $rules;
    }
    public function messages(): array
    {
        return [
            'city_id.required' => 'The DSD field is required.',
            'city_id.exists' => 'The selected DSD is invalid.',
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

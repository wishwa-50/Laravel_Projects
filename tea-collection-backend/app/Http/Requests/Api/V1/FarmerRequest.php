<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\FarmerStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class FarmerRequest extends FormRequest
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
            'code'=> ['required', 'string', 'max:20', 'unique:farmers,code,'.$this->route('farmer')],
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:50', 'unique:farmers,email,'.$this->route('farmer')],
            'nic' => ['required', 'string', 'max:15', 'unique:farmers,nic,'.$this->route('farmer')],
            'mobile' => ['required', 'string', 'max:10', 'unique:farmers,mobile,'.$this->route('farmer')],
            'payment_method' => [],
            'nic_copy' => ['nullable', 'image', 'mimes:jpeg,png,jpg'],
            'status' => ['nullable', new Enum(FarmerStatus::class)],
            'locations' => ['required', 'array'],
            'locations.*.acre' => ['required', 'numeric', 'min:1'],
            'locations.*.village_id' => ['required', 'numeric', 'exists:villages,id'],
            'locations.*.longitude' => ['required', 'numeric', 'min:5'],
            'locations.*.latitude' => ['required', 'numeric', 'min:5'],
        ];
    }
}

<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleMakeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'vehicle_make' => 'required|unique:vehicle_makes,vehicle_make',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['vehicle_make'] = 'required|unique:vehicle_makes,vehicle_make,' . $this->route('vehicle_make');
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

<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleMakeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    // public function rules(): array
    // {
    //     $rules = [
    //         'vehicle_type_id' => 'required|exists:vehicle_types,id',
    //         'vehicle_make' => 'required|unique:vehicle_makes,vehicle_make',
    //     ];

    //     if ($this->isMethod('patch') || $this->isMethod('put')) {
    //         $rules['vehicle_make'] = 'required|unique:vehicle_makes,vehicle_make,' . $this->route('vehicle_make');
    //     }

    //     return $rules;
    // }

            public function rules(): array
        {
            // get the current record id from route (for update case)
            $vehicleMakeId = $this->route('vehicle_make');

            return [
                'vehicle_type_id' => [
                    'required',
                    'exists:vehicle_types,id',
                ],
                'vehicle_make' => [
                    'required',
                    Rule::unique('vehicle_makes', 'vehicle_make')
                        ->where(fn ($q) => $q->where('vehicle_type_id', $this->vehicle_type_id))
                        ->ignore($vehicleMakeId), // allow updating same record
                ],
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

<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\FarmerStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CollectionRequest extends FormRequest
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
            'farmer_location_id' => 'required|exists:farmer_locations,id',
            'vehicle_session_id' => 'required|exists:vehicle_sessions,id',
            'total_bags' => 'required|integer|min:1',
            'total_weight' => 'required|numeric|min:0',
            'total_wet_weight' => 'nullable|numeric|min:0',
            'total_wet_bags' => 'nullable|integer|min:0',
            'date_time' => 'required|date_format:Y-m-d H:i:s',
            'image' => 'nullable|string',

            // Collection details (array of objects)
            'collection_details' => 'required|array|min:1',
            'collection_details.*.weight' => 'required|numeric|min:0',
            'collection_details.*.is_wet' => 'required|boolean',
            'collection_details.*.wet_weight' => 'nullable|numeric|min:0',
            'collection_details.*.bags_count' => 'required|integer|min:1',
            'collection_details.*.bags_weight' => 'required|numeric|min:0',
            'collection_details.*.image' => 'nullable|string',
            'bag_weight' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'collection_details.required' => 'At least one collection detail is required.',
            'collection_details.*.weight.required' => 'Weight is required for each collection detail.',
            // Add more custom messages if needed
        ];
    }
}

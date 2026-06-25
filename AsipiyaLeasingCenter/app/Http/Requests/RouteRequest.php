<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RouteRequest extends FormRequest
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
            'route_name'      => 'required|string|max:255',
            'root_code'       => 'required|string|max:45',
            'id_officer'      => 'nullable|integer', // Made nullable as we use officers array now
            'officers'        => 'nullable|array',   // Array of officer IDs
            'officers.*'      => 'integer', // Validate each ID
            'collection_type' => 'required|in:customizable,customable,fixed',
            'collection_date' => [
                'nullable',
                'required_if:collection_type,customable',
                Rule::in($this->allowedRouteDays())
            ],
            'id' => 'nullable|integer',
            // For update context, we might need center_id (route id) if logic depends on it, but here just validation.
            // If checking uniqueness, we might need to ignore current id.
            // Currently RouteController didn't check uniqueness of name/code, so I'll stick to existing checks.
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Normalize customable -> customizable
        if ($this->has('collection_type') && $this->collection_type === 'customable') {
            $this->merge([
                'collection_type' => 'customizable',
            ]);
        }

        // Handle collection_date logic equivalent to controller
        // "force Monday when not fixed" logic is actually for saving, not validation, 
        // but we can ensure clean data here.
        // "force Monday when not fixed" logic removed to allow null/empty values
        if ($this->collection_type == 'fixed') {
            $this->merge([
                'collection_date' => null,
            ]);
        }

        // Map old field names if they are still submitted (for safety, though we plan to change view)
        if ($this->has('route_incharge')) {
            $this->merge(['id_officer' => $this->route_incharge]);
        }
        if ($this->has('route')) {
            $this->merge(['route_name' => $this->route]);
        }
        if ($this->has('route_code')) {
            $this->merge(['root_code' => $this->route_code]);
        }
    }

    /**
     * Get the allowed route days.
     */
    private function allowedRouteDays(): array
    {
        return [
            'monday',
            'tuesday',
            'wednesday',
            'thursday',
            'friday',
            'saturday',
            'sunday',
            'first_week_monday',
            'first_week_tuesday',
            'first_week_wednesday',
            'first_week_thursday',
            'first_week_friday',
            'first_week_saturday',
            'first_week_sunday',
            'second_week_monday',
            'second_week_tuesday',
            'second_week_wednesday',
            'second_week_thursday',
            'second_week_friday',
            'second_week_saturday',
            'second_week_sunday',
            'third_week_monday',
            'third_week_tuesday',
            'third_week_wednesday',
            'third_week_thursday',
            'third_week_friday',
            'third_week_saturday',
            'third_week_sunday',
            'fourth_week_monday',
            'fourth_week_tuesday',
            'fourth_week_wednesday',
            'fourth_week_thursday',
            'fourth_week_friday',
            'fourth_week_saturday',
            'fourth_week_sunday',
        ];
    }
}

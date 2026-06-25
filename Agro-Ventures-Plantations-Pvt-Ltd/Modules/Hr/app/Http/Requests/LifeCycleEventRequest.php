<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Hr\app\Models\LifeCycleEvent;

class LifeCycleEventRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $life_cycle_event = $this->route('life_cycle_event');
        $rules = [
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'event_type_id' => [
                'required', 
                'not_in:0', 
                'exists:event_types,id',
            ],
            'event_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
        ];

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

<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Hierarchy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSalesPersonHasHierarchyRequest extends FormRequest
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
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'heirarchy_id' => ['required', 'integer', 'exists:hierarchical_positions,id'],
            'sales_person_id' => ['required', 'integer', 'exists:sales_persons,id', 'unique:sales_person_has_hierarchy,sales_person_id',],
            'reporting_sales_person_id' => [
                Rule::requiredIf(function () {
                    return (int) $this->heirarchy_id !== 1;
                }),
                'nullable',
                'integer',
                'exists:sales_person_has_hierarchy,sales_person_id',
            ],
        ];
    }
}

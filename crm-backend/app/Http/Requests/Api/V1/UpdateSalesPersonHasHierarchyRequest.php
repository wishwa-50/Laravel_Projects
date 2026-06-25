<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSalesPersonHasHierarchyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'heirarchy_id' => ['required', 'integer', 'exists:hierarchical_positions,id'],


            'sales_person_id' => [
                'required',
                'integer',
                'exists:sales_persons,id',
                Rule::unique('sales_person_has_hierarchy', 'sales_person_id')
                    ->ignore($this->route('id')),
            ],
        ];
    }
}

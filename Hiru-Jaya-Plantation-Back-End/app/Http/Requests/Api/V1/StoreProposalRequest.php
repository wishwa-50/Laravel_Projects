<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ComissionMethods;
use App\Enums\PaymentTypes;
use App\Enums\Relationships;
use App\Models\ProposalHasTrees;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Titles;
use Illuminate\Validation\Rules\Enum;

class StoreProposalRequest extends FormRequest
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

        $proposalId = $this->route('proposal') ?? null;
        //dd($salesPersonId);

        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'sales_person_id' => ['required', 'integer', 'exists:sales_persons,id'],
            'plant_plan_id' => ['required', 'integer', 'exists:plant_plans,id'],
            'plant_type_id' => ['required', 'integer', 'exists:plant_types,id'],
            'commission_type_id' => ['required', 'integer', 'exists:commission_types,id'],
            // 'plant_state_id' => ['required', 'integer', 'exists:plant_states,id'],
            'plant_quantity' => ['nullable', 'integer', 'required_without:tree_quantity'],
            'tree_quantity' => ['nullable', 'integer', 'required_without:plant_quantity'],
            'land_acres' => ['nullable', 'integer'],
            'proposed_total_paymment' => ['required', 'decimal:2'],
            'payment_type' => ['required', new Enum(PaymentTypes::class)],
            'no_of_installments' => ['nullable', 'integer'],
            'first_installment' => ['nullable', 'decimal:2'],
            'monthly_installment' => ['nullable', 'decimal:2'],
            'nominee_full_name' => ['required', 'string', 'max:255'],
            'nominee_dob' => ['required', 'date'],
            'nominee_relationship' => ['required', new Enum(Relationships::class)],
            'nominee_nic' => ['required', 'string', 'max:10'],
            'customer_signature' => ['required', 'string'],

            // 'tree_id' => ['required', 'array', 'min:1'],
            // 'tree_id.*' => [
            //     'integer',
            //     'distinct',
            //     'exists:plants,id',
            //     function ($attribute, $value, $fail) use ($proposalId) {
            //         $query = ProposalHasTrees::where('plant_id', $value);

            //         // If updating, exclude trees already assigned to this proposal
            //         if ($proposalId) {
            //             $query->where('proposal_id', '!=', $proposalId);
            //         }

            //         if ($query->exists()) {
            //             $fail("Tree with ID {$value} is already assigned to another proposal.");
            //         }
            //     },
            // ],


        ];
    }
}

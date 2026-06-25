<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PolicyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
             return [
            'id' => $this->id,
            'policy_code' => $this->policy_code,
            'proposal' => $this->proposal,
            'customer' => $this->proposal->customer,
            'sales_person' => $this->proposal->sales_person,
            'agreement_status' => $this->agreementStatus(),
            'ownership_certificate_status' => $this->ownershipcerificatestatus(),
            'agreement_issue_date' => $this->agreementIssueDate(),
            'policy_status' => $this->policy_status
        ];



    }
}

<?php

namespace Modules\GroupLoan\app\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupLoanMappingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'group_name' => $this->group->group_code ?? '-',
            'center' => $this->group->center->center_name ?? '-',
            'facility_code' => $this->facility_code ?? '-',
            'customer_nic' => $this->customer->nic ?? '-',
            'customer_name' => $this->customer->full_name ?? '-',
            'guarantor_1_nic' => $this->guarantor1->nic ?? '-',
            'guarantor_1' => $this->guarantor1->full_name ?? '-',
            'guarantor_2_nic' => $this->guarantor2->nic ?? '-',
            'guarantor_2' => $this->guarantor2->full_name ?? '-',
            'guarantor_3_nic' => $this->guarantor3->nic ?? '-',
            'guarantor_3' => $this->guarantor3->full_name ?? '-',
            'guarantor_4_nic' => $this->guarantor4->nic ?? '-',
            'guarantor_4' => $this->guarantor4->full_name ?? '-',
        ];
    }
}

<?php

namespace Modules\Leasings\app\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LeasingDueResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'Branch Name' => $this->facility->customer->branch->name ?? '',
            'Product Name' => $this->facility->products->product_name ?? '',
            'Customer Code' => $this->facility->customer->code ?? '',
            'Customer Name' => $this->facility->customer->name_with_initial ?? '',
            'NIC' => $this->facility->customer->nic ?? '',
            'Facility Code' => $this->facility->facility_code ?? '',
            'Disbursement Date' => $this->facility->grunting_date ? Carbon::parse($this->facility->grunting_date)->format('Y-m-d') : '',
            'Due Date' => $this->date ? Carbon::parse($this->date)->format('Y-m-d') : '',
            'Compulsory Savings' => number_format($this->compulsory ?? 0, 2),
            'Interest Income Due' => number_format($this->interest ?? 0, 2),
            'Capital Due' => number_format($this->capital ?? 0, 2),
            'Total Due' => number_format(($this->interest ?? 0) + ($this->capital ?? 0), 2),
            'Facility Status' => $this->facility->facility_status ?? '',
        ];
    }
}

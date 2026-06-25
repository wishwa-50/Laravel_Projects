<?php

namespace Modules\GroupLoan\app\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupLoanDueExportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
         $lastFamilyDetail = $this->facility->customer->family_details()->latest()->first();
        return [
            'Branch Name' => $this->facility->customer->branch->name ?? '',
            'Center' => $lastFamilyDetail->center->center_name ?? '',
            'Product Name' => $this->facility->products->product_name ?? '',
            'Customer Code' => $this->facility->customer->code ?? '',
            'Customer Name' => $this->facility->customer->name_with_initial ?? '',
            'NIC' => $this->facility->customer->nic ?? '',
            'Facility Code' => $this->facility->facility_code ?? '',
            'Disbursement Date' => $this->facility->grunting_date ? Carbon::parse($this->facility->grunting_date)->format('Y-m-d') : '',
            'Due Date' => $this->date ? Carbon::parse($this->date)->format('Y-m-d') : '',
            'FDO' => $this->getFdo() ?? '',
            'Compulsory Savings' => number_format($this->compulsory ?? 0, 2),
            'Interest Income Due' => number_format($this->interest ?? 0, 2),
            'Capital Due' => number_format($this->capital ?? 0, 2),
            'Total Due' => number_format(($this->interest ?? 0) + ($this->capital ?? 0), 2),
            'Facility Status' => $this->facility->facility_status ?? '',
        ];
    }
    private function getFdo()
    {
        foreach ($this->facility->customer->family_details as $fdo) {
            if ($fdo->status === "active") {
                return $fdo->center->fdo->name ?? "";
            }
        }
        return '';
    }
}


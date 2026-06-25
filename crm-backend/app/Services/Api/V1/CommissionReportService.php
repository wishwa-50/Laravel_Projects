<?php

namespace App\Services\Api\V1;

use App\Models\CommissionReport;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class CommissionReportService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = CommissionReport::query();
            $commissionReportService = new QueryFilter();
            $commissionReports = $commissionReportService->apply($query, $filters)->get();

            return $commissionReports;
        } catch (\Throwable $th) {
            Log::error('commissionReports filter failed', ['error' => $th]);
            throw $th;
        }
    }

    // public function create(array $data): CommissionReport
    // {

    //     try {
    //         $commissionReport = new CommissionReport();
    //         $commissionReport->name = $data['name'];
    //         $commissionReport->code = $data['code'];
    //         $commissionReport->save();
    //         return $commissionReport;
    //     } catch (\Throwable $th) {
    //         Log::error('CommissionReport creation failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }

    // public function update(CommissionReport $commissionReport, array $data): CommissionReport
    // {
    //     try {

    //         $commissionReport->update($data);
    //         $commissionReport = CommissionReport::find($commissionReport->id);

    //         return $commissionReport;
    //     } catch (\Throwable $th) {
    //         Log::error('CommissionReport update failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }
    // public function delete(CommissionReport $commissionReport): bool
    // {
    //     try {
    //         return $commissionReport->delete();
    //     } catch (\Throwable $th) {
    //         Log::error('CommissionReport deletion failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }

    public function getCommissionByProposal(string $id): Collection
    {
        $commissions = CommissionReport::where('proposal_id', $id)->get();
        return $commissions;
    }

    public function getCommissionBysalesPerson(string $id): Collection
    {
        $commissions = CommissionReport::whereHas('sales_person_has_hierarchy', function ($query) use ($id) {
                       $query->where('sales_person_id', $id);})
                       ->get();
        return $commissions;
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\Api\V1\CommissionReportService;
use App\Http\Resources\Api\V1\CommissionReportResource;
use App\Http\Resources\Api\V1\CommissionReportCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CommissionReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CommissionReportService $commissionReportService)
    {
        try {
            $reports = $commissionReportService->filter($request->all());

            return responseSuccess(new CommissionReportCollection($reports));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('reports show failed', ['error' => $th]);

            return responseError(__('reports not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_commissions_proposalwise(CommissionReportService $commissionReportService , String $id){
        try{
            $reports = $commissionReportService->getCommissionByProposal($id);
            return responseSuccess(new CommissionReportCollection($reports));
        }
        catch(Throwable $th){
            Log::error('reports show failed', ['error' => $th]);
            return responseError(__('reports not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_commissions_salespersonwise(CommissionReportService $commissionReportService , String $id){
        try{
            $reports = $commissionReportService->getCommissionBysalesPerson($id);
            return responseSuccess(new CommissionReportCollection($reports));
        }
        catch(Throwable $th){
            Log::error('reports show failed', ['error' => $th]);
            return responseError(__('reports not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}

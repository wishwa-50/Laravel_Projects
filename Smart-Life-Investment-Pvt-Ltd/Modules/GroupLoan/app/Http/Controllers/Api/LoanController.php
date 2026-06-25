<?php

namespace Modules\GroupLoan\app\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\GroupLoan\app\Models\GroupLoanCenterHasFDO;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanPayment;

class LoanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $centerIds = GroupLoanCenterHasFDO::where('fdo_id', $request->user()->id)->pluck('center_id')->toArray();

        $loans = GroupLoanFacilityDetail::with('customer', 'payments')
            ->whereIn('facility_status', ['activated', 'matured'])
            ->whereHas('loan_code', function($q) use($centerIds) {
                $q->whereIn('center_id', $centerIds);
            })
            ->get();

        return $this->sendResponse(
            true,
            'Loans retrieved',
            $loans,
        );
    }

    public function collectionSummary(Request $request): JsonResponse
    {
        $centers = GroupLoanCenterHasFDO::with('center')->where('fdo_id', $request->user()->id)->get();
        $data = [];

        foreach ($centers as $center)
        {
            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWeek = Carbon::now()->endOfWeek();
            
            $loans = GroupLoanFacilityDetail::with('customer', 'payments')
                ->whereIn('facility_status', ['activated', 'matured'])
                ->whereHas('loan_code', function($q) use($center) {
                    $q->where('center_id', $center->center->id);
                })
                ->get();

            $facilityIds = $loans->pluck('id')->toArray();
            $payments = GroupLoanPayment::where('status', 'confirm')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->whereIn('facility_id', $facilityIds)->get();

            $centerData = [
                'name' => $center->center->center_name,
                'total' => $loans->count(),
                'collected' => $payments->count(),
                'pending' => $loans->count() - $payments->count(),
                'amount' => $payments->sum('paid_amount'),
            ];

            array_push($data, $centerData);
        }


        return $this->sendResponse(
            true,
            'Collection summary generated!',
            $data,
        );
    }

    public function addPosPayments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payments' => 'required',
        ]);

        if ($validator->fails())
        {
            return $this->sendResponse(
                false,
                'Validation Error',
                $validator->errors(),
                422,
            );
        }
        
        DB::table('group_loan_pos_payments')->insert($request->payments);

        return $this->sendResponse(
            true,
            'Payments inserted!',
            $this->emptyResponse(),
        );
    }
}
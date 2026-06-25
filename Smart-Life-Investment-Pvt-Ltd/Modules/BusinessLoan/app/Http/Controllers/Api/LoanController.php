<?php

namespace Modules\BusinessLoan\app\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\app\Models\Branch;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanRoute;

class LoanController extends Controller
{
    public array $data = [];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $branchIds = BusinessLoanRoute::where('fdo_id', $request->user()->id)->pluck('branch')->toArray();

        $loans = BusinessLoanFacilityDetails::with('customer', 'payments')
            ->whereIn('facility_status', ['activated', 'matured'])
            ->whereHas('loan_code', function($q) use($branchIds) {
                $q->whereIn('branch_id', $branchIds);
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
        $branches = BusinessLoanRoute::with('branch')->where('fdo_id', $request->user()->id)->get();
        $data = [];

        foreach ($branches as $branch)
        {
            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWeek = Carbon::now()->endOfWeek();

            $loans = BusinessLoanFacilityDetails::with('customer', 'payments')
                ->whereIn('facility_status', ['activated', 'matured'])
                ->whereHas('loan_code', function($q) use($branch) {
                    $q->where('branch_id', $branch->branch);
                })
                ->get();

            $branchName = Branch::find($branch->branch)->name;

            $facilityIds = $loans->pluck('id')->toArray();
            $payments = BusinessLoanPayment::where('status', 'confirm')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->whereIn('facility_id', $facilityIds)->get();

            $centerData = [
                'name' => $branchName,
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

        DB::table('business_loan_pos_payments')->insert($request->payments);

        return $this->sendResponse(
            true,
            'Payments inserted!',
            $this->emptyResponse(),
        );
    }
}

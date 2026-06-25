<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityHasActivation;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanFacilitySingleFacilityActiveRequest;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilitySingleFacilityActive;

class PersonalLoanFacilitySingleFacilityActiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('personalloan::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonalLoanFacilitySingleFacilityActiveRequest $request)
    {
        try {
            DB::beginTransaction();
            $facility = PersonalLoanFacilityDetails::where('id', $request->facility_id)->first();
            $due_date = '';
            $maturity_date = '';
            if ($facility->repayment_type == "weekly") {
                $oneWeekLater = Carbon::now()->addWeek();
                $due_date = $oneWeekLater->toDateString();
                $maturity = Carbon::now()->addWeeks($facility->period);
                $maturity_date = $maturity->toDateString();
            } elseif ($facility->repayment_type == "monthly") {
                $oneMonthLater = Carbon::now()->addMonth();
                $due_date = $oneMonthLater->toDateString();
                $maturity = Carbon::now()->addMonths($facility->period);
                $maturity_date = $maturity->toDateString();
            } elseif ($facility->repayment_type == "daily") {
                $oneDayLater = Carbon::now()->addDay();
                $due_date = $oneDayLater->toDateString();
                $maturity = Carbon::now()->addDays($facility->period);
                $maturity_date = $maturity->toDateString();
            } elseif ($facility->repayment_type == "by_weekly") {
                $oneWeekLater = Carbon::now()->addWeeks(2);
                $due_date = $oneWeekLater->toDateString();
                $maturity = Carbon::now()->addWeeks(2 * $facility->period);
                $maturity_date = $maturity->toDateString();
            }
            $facility->update([
                'facility_status' => 'activated',
                'maturity_date' => $maturity_date,
                'due_date' => $due_date,
                'grunting_date' => now(),
                'updated_by' => auth()->user()->id,
            ]);

            $approval = new PersonalLoanFacilityHasActivation();
            $approval->facility_id = $facility->id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->status = 'activated';
            $approval->save();

            $request->merge([
                'active_by' => auth()->user()->id,
            ]);
            $singleFacilityActive = PersonalLoanFacilitySingleFacilityActive::create($request->all());
            DB::commit();
            if ($facility && $singleFacilityActive) {
                return response()->json(['message' => 'Loan Activated', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('personalloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('personalloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}

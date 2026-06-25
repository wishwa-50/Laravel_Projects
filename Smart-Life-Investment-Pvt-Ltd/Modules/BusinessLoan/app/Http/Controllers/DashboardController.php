<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $pending_loans = BusinessLoanFacilityDetails::where('facility_status', 'pending')->count();
            $active_loans = BusinessLoanFacilityDetails::where('facility_status', 'activated')->count();
            $canceled_loans = BusinessLoanFacilityDetails::where('facility_status', 'canceled')->count();
            $matured_loans = BusinessLoanFacilityDetails::where('facility_status', 'matured')->count();
            $settled_loans = BusinessLoanFacilityDetails::where('facility_status', 'settled')->count();
            $rescheduled_loans = BusinessLoanFacilityDetails::where('facility_status', 'rescheduled')->count();

            return view(
                'businessloan::Dashboard.dashboard',
                ['pending_loan' => $pending_loans, 'active_loan' => $active_loans, 'canceled_loan' => $canceled_loans, 'matured_loan' => $matured_loans, 'settled_loans' => $settled_loans, 'rescheduled_loans' => $rescheduled_loans]
            );
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('businessloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('businessloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('businessloan::edit');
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

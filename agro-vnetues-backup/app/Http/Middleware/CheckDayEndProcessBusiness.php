<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\BusinessLoan\app\Models\BusinessLoanDayEnd;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Symfony\Component\HttpFoundation\Response;

class CheckDayEndProcessBusiness
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();  // Use the Route facade
            $yesterday = \Carbon\Carbon::yesterday()->format('Y-m-d');
            $loanCount = BusinessLoanFacilityDetails::count();
            if ($loanCount > 0) {
                $business_day_end = BusinessLoanDayEnd::where('date', $yesterday)->first();
                if ($currentRoute !== 'business_loan.bl_day_end.index' && !$business_day_end) {
                    return redirect()->route('business_loan.bl_day_end.index')->with('message', "Please process yesterday's 'Business Loan' day end before starting the system process");
                }
            }
            return $next($request);
        } catch (\Throwable $th) {
            return redirect()->route('/');
        }
    }
}

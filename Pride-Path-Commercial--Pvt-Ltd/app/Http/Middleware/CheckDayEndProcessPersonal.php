<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\PersonalLoan\app\Models\PersonalLoanDayEnd;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Symfony\Component\HttpFoundation\Response;

class CheckDayEndProcessPersonal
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
            $loanCount = PersonalLoanFacilityDetails::count();
            if ($loanCount > 0) {
                $personal_day_end = PersonalLoanDayEnd::where('date', $yesterday)->first();
                if ($currentRoute !== 'personal_loan.pl_day_end.index' && !$personal_day_end) {
                    return redirect()->route('personal_loan.pl_day_end.index')->with('message', "Please process yesterday's 'Personal Loan' day end before starting the system process");
                }
            }
            return $next($request);
        } catch (\Throwable $th) {
            return redirect()->route('/');
        }
    }
}

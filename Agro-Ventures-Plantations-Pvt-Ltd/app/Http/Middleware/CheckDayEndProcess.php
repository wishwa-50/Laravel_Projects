<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;  // Add this line
use Modules\BusinessLoan\app\Models\BusinessLoanDayEnd;
use Modules\GroupLoan\app\Models\GroupLoanDayEnd;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\Leasings\app\Models\LeasingDayEnd;
use Modules\PersonalLoan\app\Models\PersonalLoanDayEnd;

class CheckDayEndProcess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        try {
            $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();  // Use the Route facade
            $yesterday = \Carbon\Carbon::yesterday()->format('Y-m-d');
            $loanCount=GroupLoanFacilityDetail::count();
            if($loanCount > 0 ){
                $micro_day_end = GroupLoanDayEnd::where('date', $yesterday)->first();
                if ($currentRoute !== 'group_loan.micro_day_end_process.index' && !$micro_day_end) {
                    return redirect()->route('group_loan.micro_day_end_process.index')->with('message', "Please process yesterday's 'Micro Loan' day end before starting the system process");
                }
            }
            return $next($request);
        } catch (\Throwable $th) {
            return redirect()->route('/');
        }
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Leasings\app\Models\LeasingDayEnd;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Symfony\Component\HttpFoundation\Response;

class CheckDayLeasing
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
            $loanCount = LeasingFacilityDetail::count();
            // if ($loanCount > 0) {
            //     $leasing_day_end = LeasingDayEnd::where('date', $yesterday)->first();
            //     if ($currentRoute !== 'leasing.le_day_end.index' && !$leasing_day_end) {
            //         return redirect()->route('leasing.le_day_end.index')->with('message', "Please process yesterday's 'Leasing' day end before starting the system process");
            //     }
            // }
            return $next($request);
        } catch (\Throwable $th) {
            return redirect()->route('/');
        }
    }
}

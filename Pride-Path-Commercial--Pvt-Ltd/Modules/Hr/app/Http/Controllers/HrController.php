<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Modules\Hr\app\Models\Branch;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Models\LeaveApplication;
use Modules\Hr\app\Models\Notice;

class HrController extends Controller
{
    /**
     * Display dashborad data.
     */
    public function dashboard()
    {
        try {
            $active_employees = Employee::where('status', 1)->count();
            $inactive_employees = Employee::where('status', 0)->count();
            $leave_count = LeaveApplication::where('status', 'approved')->count();
            $branches = Branch::where('status', 1)->count();

            $notices = Notice::where('status', 'active')->orderBy('publish_date', 'ASC')->get();
            $holidays = HolidayCalendar::where('year', date('Y'))->orderBy('from_date', 'ASC')->get();
            $data = [
                'active_employees' => $active_employees,
                'inactive_employees' => $inactive_employees,
                'leave_count' => $leave_count,
                'branches' => $branches,
                'notices' => $notices,
                'holidays' => $holidays,
            ];
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    // public function redirectToHr()
    // {
    //     $hrToken = session('hr_token');
    //     $role = session('role');
    //     $permissions = session('permissions');
    //     $module_id = session('module_id');
    //     $company_id = session('company_id');
    //     $user = session('user');
    //     $avatar = session('avatar');

    //     $url = "http://localhost:8080/?token={$hrToken}";
    //     $url .= "&role=" . urlencode($role);
    //     $url .= "&permissions=" . urlencode(json_encode($permissions));
    //     $url .= "&module_id=" . urlencode($module_id);
    //     $url .= "&company_id=" . urlencode($company_id);
    //     $url .= "&user=" . urlencode(json_encode($user));
    //     $url .= "&avatar=" . urlencode($avatar);

    //     return redirect()->away($url);
    // }

    public function redirectToHr()
    {
        $encryptedToken = Crypt::encryptString(session('hr_token'));
        return view('hr::redirect_to_hr', [
            'hrToken' => $encryptedToken,
        ]);
    }

    
}

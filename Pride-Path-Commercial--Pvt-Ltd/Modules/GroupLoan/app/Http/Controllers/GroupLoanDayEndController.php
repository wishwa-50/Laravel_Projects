<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;
use Modules\GroupLoan\app\Models\GroupLoanDayEnd;
use Yajra\DataTables\DataTables;

class GroupLoanDayEndController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-day_end-micro_loan_day_end-module|admin-day_end-micro_loan_day_end-view', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->filled('date')) {
                    $is_exist = GroupLoanDayEnd::where('date', $request->date)->whereNull('error_message')->exists();
                    if ($is_exist) {
                        return response()->json(['message' => 'Already processed'], 500);
                    } else {
                        $data = dispatch_sync(new GroupLoanDayEndJob($request->date));
                        // $data = dispatch(new GroupLoanDayEndJob($request->date));
                    }
                }
                $data = GroupLoanDayEnd::latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "processed" ? '<span class="badge bg-success">processed</span>' : '<span class="badge bg-danger">' . $data->status . '</span>';
                    })
                    ->addColumn('time', function ($data) {
                        return $data->created_at->format('H:i:s');
                    })
                    ->addColumn('error_message', function ($data) {
                        return $data->error_message ? $data->error_message : '<span class="badge bg-success">No errors</span>';
                    })
                    ->rawColumns(['status', 'time', 'error_message'])
                    ->make(true);
            }
            $yesterday = \Carbon\Carbon::yesterday()->format('Y-m-d');
            $today = \Carbon\Carbon::now()->format('Y-m-d');
            $micro_day_end = GroupLoanDayEnd::where('date', $yesterday)->first();
            if ($micro_day_end) {
                $date = $today;
            } else {
                $date = $yesterday;
            }
            return view('grouploan::DayEnd.index', ['date' => $date]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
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
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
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

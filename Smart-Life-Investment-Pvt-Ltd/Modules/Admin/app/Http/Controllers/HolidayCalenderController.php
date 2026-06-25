<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\HolidayCalenderRequest;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Models\HolidayType;
use Yajra\DataTables\Facades\DataTables;

class HolidayCalenderController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-loan-holiday_calender-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-loan-holiday_calender-view|admin-loan-holiday_calender-update|admin-loan-holiday_calender-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-loan-holiday_calender-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-loan-holiday_calender-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = HolidayCalender::with('branch_data');
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('branch', function ($data) {
                        return !is_null($data->branch_data) ? str_replace("_", " ", $data->branch_data->name) : '';
                    })
                    ->addColumn('product', function ($data) {
                        return ucfirst(strtolower(str_replace("_", " ", $data->product)));
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-loan-holiday_calender-update')) {
                        $buttons .= '<button class="btn btn-warning btn-sm btnEdit" data-bs-toggle="modal"';
                        $buttons .= 'data-id=\'' . $data->id . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-loan-holiday_calender-delete')) {
                        $buttons .= ' <button class="btn btn-danger btn-sm"
                         onclick="handleDelete(\'' . route('admin.holiday_calendar.destroy', $data['id']) . '\',
                          { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
//                    ->rawColumns(['visible_products', 'action'])
                    ->make(true);
            }
            $branches = Branch::all();
            $holiday_types = HolidayType::all();
            return view('admin::Loan.holiday_calendar', compact('branches', 'holiday_types'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HolidayCalenderRequest $request)
    {
//        dd($request->all());
        DB::beginTransaction();
        try {
            $loanCharge = new HolidayCalender();
            $loanCharge->holiday_date = Carbon::parse($request->holiday_date)->format('Y-m-d');
            $loanCharge->type = $request->type;
            $loanCharge->holiday_name = $request->holiday_name;
            $loanCharge->holiday_type_id = $request->holiday_type_id;
            $loanCharge->all_branch_and_product = ($request->type === 'all') ? $request->all_branch_and_product : '';
            if ($request->product !== null)
                $loanCharge->product = $request->product;
            if ($request->branch_id !== null)
                $loanCharge->branch_id = $request->branch_id;
            $loanCharge->save();

            $data = [
                'holiday_name' => $request->holiday_name,
                'from_date' => $loanCharge->holiday_date,
                'to_date' => $loanCharge->holiday_date,
                'holiday_type_id' => $request->holiday_type_id,
                'year' => Carbon::parse($request->holiday_date)->format('Y'),
                'no_of_days' => 1,
                'company_id' => 2,
                'created_by' => auth()->user()->id,
            ];

            HolidayCalendar::create($data);

            DB::commit();
            return response()->json(['message' => 'Holiday Created Successfully !', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return HolidayCalender::with('branch_data')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HolidayCalenderRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $loanCharge = HolidayCalender::findOrFail($id);
            $loanCharge->holiday_date = Carbon::parse($request->holiday_date)->format('Y-m-d');
            $loanCharge->type = $request->type;
            $loanCharge->holiday_name = $request->holiday_name;
            $loanCharge->holiday_type_id = $request->holiday_type_id;
            $loanCharge->all_branch_and_product = ($request->type === 'all') ? $request->all_branch_and_product : '';
            if ($request->product !== null)
                $loanCharge->product = $request->product;
            if ($request->branch_id !== null)
                $loanCharge->branch_id = $request->branch_id;
            $loanCharge->update();

            $data = [
                'from_date' => $loanCharge->holiday_date,
                'to_date' => $loanCharge->holiday_date,
            ];
            
            $values = [
                'holiday_name' => $request->holiday_name,
                'holiday_type_id' => $request->holiday_type_id,
                'year' => Carbon::parse($request->holiday_date)->format('Y'),
                'no_of_days' => 1,
                'company_id' => 2,
                'created_by' => auth()->user()->id,
            ];
            
            HolidayCalendar::updateOrCreate($data, $values);
            DB::commit();
            return response()->json(['message' => 'Holiday updated successfully'],200);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $loanCharge = HolidayCalender::findOrFail($id);
        HolidayCalendar::where('from_date', $loanCharge->holiday_date)->delete();
        $loanCharge->delete();
        return response()->json(['message' => 'Holiday deleted successfully'],200);
    }
}

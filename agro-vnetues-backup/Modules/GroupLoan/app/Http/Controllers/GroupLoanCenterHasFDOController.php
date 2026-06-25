<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\GroupLoan\app\Http\Requests\GroupLoanCenterHasFDORequest;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanCenterHasFDO;
use Yajra\DataTables\Facades\DataTables;

class GroupLoanCenterHasFDOController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-operation-add_change_fdo-add_change', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-operation-add_change_fdo-view|micro_loan-operation-add_change_fdo-add_change', ['only' => ['index', 'show']]);

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if(auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanCenterHasFDO::with('center', 'center.branch', 'fdo');
                }else{
                    $center_ids = GroupLoanCenter::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanCenterHasFDO::with('center', 'center.branch', 'fdo')->whereIn('center_id', $center_ids);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('id', function ($data) {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo_status', function ($data) {
                        $status = $data->fdo_status;
                        switch ($status) {
                            case 'active':
                                $badgeClass = 'badge bg-success text-uppercase';
                                break;
                            case 'inactive':
                                $badgeClass = 'badge bg-danger text-uppercase';
                                break;
                        }
                        return '<span class="' . $badgeClass . '  ">' . $status . '</span>';
                    })
                    ->rawColumns(['action', 'fdo_status'])
                    ->make(true);
            }
            if(auth()->user()->hasRole('super_admin')) {
                $branchs = Branch::with('centers')->get();
            }else{
                $branchs = Branch::with('centers')->where('id',auth()->user()->branch_id??'')->get();
            }
            $centers = GroupLoanCenter::all();
            $users = User::with('userDetails', 'userDetails.designation')
                ->whereHas('userDetails.designation', function ($query) use ($request) {
                    $query->whereIn('code',['FDO','fdo']);
                })->get();
            return view('grouploan::CRO.index', compact('branchs', 'users', 'centers'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanCenterHasFDORequest $request)
    {
        try {
            DB::beginTransaction();

            $latestCRO = GroupLoanCenterHasFDO::where('center_id', $request->center_id)
                ->where('fdo_status', 'active')
                ->latest()
                ->first();
            if ($latestCRO) {
                $latestCRO->inactive_date = Carbon::now()->format('Y-m-d');
                $latestCRO->fdo_status = 'inactive';
                $latestCRO->updated_by = auth()->user()->id;
                $latestCRO->update();
            }
            $request->merge([
                'created_by' => auth()->user()->id,
                'active_date' => Carbon::now()
            ]);
            $cro = GroupLoanCenterHasFDO::create($request->all());

            $center = GroupLoanCenter::where('id', $request->center_id)->first();
            $center->fdo_id = $request->fdo_id;
            $center->updated_by = auth()->user()->id;
            $center->update();

            DB::commit();
            if ($cro) {
                return response()->json(['message' => 'FDO Changed', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'something went wrong please try again !', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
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
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function getCenter($id)
    {
        $centers = GroupLoanCenter::where('branch_id', $id)->get();
        return $centers;
    }
}

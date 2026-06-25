<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ActivityLogHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\Facades\DataTables;

class AuditLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('date')) {
                    $dates = explode(' to ', $request->date);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                        $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                    }
                }
                if($request->data_action=='ald_data'){
                    $data = ActivityLogHistory::latest('id');
                    $data ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('history_created_at', [$startDate, $endDate]);
                    });
                }else{
                    $data = ActivityLog::latest('id');
                    $data ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('created_at', [$startDate, $endDate]);
                    });
                }
                $data->when($request->event && $request->event != 'all', function ($query) use ($request) {
                    $query->where('action', $request->event);
                });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('user', function ($data) {
                        $user=User::find($data->user_id);
                        if($user){
                            return $user->name;
                        }else{
                            return '';
                        }
                    })
                    ->addColumn('data', function ($data) {
                        $old_data = json_decode($data->old_data, true);
                        $new_data = json_decode($data->new_data, true);

                        return '<button class="btn btn-info btn-sm show-user"
                                    data-id="' . $data->id . '"
                                    data-old="' . htmlspecialchars(json_encode($old_data), ENT_QUOTES, 'UTF-8') . '"
                                    data-new="' . htmlspecialchars(json_encode($new_data), ENT_QUOTES, 'UTF-8') . '">
                                    <i class="ri-eye-fill"></i>
                                </button>';
                    })
                    ->addColumn('updated_at', function ($data) {
                        return $data->updated_at->format('Y-m-d H:i:s');
                    })
                    ->rawColumns(['data'])
                    ->make(true);
            }
            return view('admin::ActivityLog.index');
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
    public function store(Request $request): RedirectResponse
    {
        //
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
        return view('admin::edit');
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

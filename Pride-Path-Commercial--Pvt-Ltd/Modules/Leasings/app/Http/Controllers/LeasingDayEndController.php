<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Leasings\app\Jobs\LeasingDayEndJob;
use Modules\Leasings\app\Models\LeasingDayEnd;
use Yajra\DataTables\DataTables;

class LeasingDayEndController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->filled('date')) {
                    $is_exist = LeasingDayEnd::where('date', $request->date)
                        ->whereNull('error_message')
                        ->exists();

                    if ($is_exist) {
                        return response()->json([
                            'error' => 'Already processed',
                            'message' => 'This date has already been processed successfully'
                        ], 422);
                    }

                    // Dispatch the job and wait for it to complete
                    dispatch_sync(new LeasingDayEndJob($request->date));
                }

                $data = LeasingDayEnd::latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "processed"
                            ? '<span class="badge bg-success">processed</span>'
                            : '<span class="badge bg-danger">' . $data->status . '</span>';
                    })
                    ->addColumn('time', function ($data) {
                        return $data->created_at->format('H:i:s');
                    })
                    ->addColumn('error_message', function ($data) {
                        return $data->error_message
                            ? $data->error_message
                            : '<span class="badge bg-success">No errors</span>';
                    })
                    ->rawColumns(['status', 'time', 'error_message'])
                    ->make(true);
            }

            // Default date logic
            $today = now()->format('Y-m-d');
            $lastProcessed = LeasingDayEnd::latest('date')->first();

            if ($lastProcessed && $lastProcessed->date == $today) {
                // If last processed date is today
                $date = $today;
            } elseif ($lastProcessed) {
                // If a previous record exists
                $date = \Carbon\Carbon::parse($lastProcessed->date)
                    ->addDay()
                    ->format('Y-m-d');
            } else {
                // If no previous record exists
                $date = $today;
            }



            return view('leasings::DayEnd.index', ['date' => $date]);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'error' => 'Processing error',
                    'message' => $e->getMessage()
                ], 500);
            }
            dd($e);
            return back()->with('message', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

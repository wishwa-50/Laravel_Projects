<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Http\Requests\HolidayCalendarRequest;

class HolidayCalendarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return HolidayCalendar::with('holidayType')->orderBy('from_date', 'ASC')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hr::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HolidayCalendarRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            
            $fromDate = new Carbon($request->from_date);
            $toDate = new Carbon($request->to_date);

            $data['year'] = date_format($fromDate, 'Y');
            $data['no_of_days'] = $fromDate->diffInDays($toDate)+1;
            $data['created_by'] = Auth::id();
            $data['company_id'] = Auth::user()->company_id;
            $holiday_calendar = HolidayCalendar::create($data);
            DB::commit();
            return response()->json($holiday_calendar, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(HolidayCalendar $holiday_calendar)
    {
        return $holiday_calendar->load('holidayType');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('hr::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HolidayCalendarRequest $request, HolidayCalendar $holiday_calendar)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            
            $fromDate = new Carbon($request->from_date);
            $toDate = new Carbon($request->to_date);

            $data['year'] = date_format($fromDate, 'Y');
            $data['no_of_days'] = $fromDate->diffInDays($toDate)+1;
            $data['updated_by'] = Auth::id();
            $holiday_calendar->update($data);         
            DB::commit();
            return response()->json($holiday_calendar, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HolidayCalendar $holiday_calendar)
    {
        try {
            $holiday_calendar->update(['deleted_by' => Auth::id()]);
            $holiday_calendar->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

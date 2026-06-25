<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\RescheduledInterviewRequest;
use Modules\Hr\app\Models\Interview;
use Modules\Hr\app\Models\RescheduledInterview;

class RescheduledInterviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-recruitment-interview_reschedule-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-recruitment-interview_reschedule-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-recruitment-interview_reschedule-delete', ['only' => ['destroy']]);
        $this->middleware('permission:hr-recruitment-interview_reschedule-approve', ['only' => ['approve']]);
        $this->middleware('permission:hr-recruitment-interview_reschedule-reject', ['only' => ['reject']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return RescheduledInterview::with('interview.applied_candidate.vacancy')->get();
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
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $interview = Interview::find($request->id);
            $data['interview_id'] = $interview->id;
            $data['old_interview_date'] = $interview->interview_date;
            $data['old_interview_time'] = $interview->interview_time;
            $data['old_interview_location'] = $interview->interview_location;
            $data['rescheduled_date'] = $request->interview_date;
            $data['rescheduled_time'] = $request->interview_time;
            $data['rescheduled_location'] = $request->interview_location;
            $data['rescheduled_remarks'] = $request->interview_remarks;
            $data['status'] = 'pending';
            $data['created_by'] = Auth::id();
            $rescheduled_interview = RescheduledInterview::create($data);

            DB::commit();
            return response()->json($rescheduled_interview, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(RescheduledInterview $rescheduled_interview)
    {
        return $rescheduled_interview->load('intreview.applied_candidate.vacancy');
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
    public function update(RescheduledInterviewRequest $request, RescheduledInterview $rescheduled_interview)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->except('id')->toArray();
            $data['interview_id'] = $request->id;
            $data['status'] = 'pending';
            $data['updated_by'] = Auth::id();
            $rescheduled_interview->update($data);

            DB::commit();
            return response()->json($rescheduled_interview, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function approve(RescheduledInterview $rescheduled_interview)
    {
        try {
            $rescheduled_interview->update(['status' => 'approved']);
            $rescheduled_interview->interview->update([
                'interview_date' => $rescheduled_interview->rescheduled_date,
                'interview_time' => $rescheduled_interview->rescheduled_time,
                'interview_location' => $rescheduled_interview->rescheduled_location,
                'status' => 'scheduled'
            ]);
            return response()->json($rescheduled_interview, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function reject(RescheduledInterview $rescheduled_interview)
    {
        try {
            $rescheduled_interview->update(['status' => 'rejected']);
            return response()->json($rescheduled_interview, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\InterviewRequest;
use Modules\Hr\app\Models\AppliedCandidate;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\Interview;

class InterviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-recruitment-interview-view|sanctum', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-recruitment-interview-create|sanctum', ['only' => ['store']]);
        $this->middleware('permission:hr-recruitment-interview-edit|sanctum', ['only' => ['update']]);
        $this->middleware('permission:hr-recruitment-interview-delete|sanctum', ['only' => ['destroy']]);
        $this->middleware('permission:hr-recruitment-interview-action|sanctum', ['only' => ['attended', 'cancelled', 'passed', 'failed']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Interview::with('applied_candidate.vacancy', 'interviewers')->get();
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
    public function store(InterviewRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->except(['interviewers'])->toArray();
            $data['vacancy_id'] = AppliedCandidate::find($request->applied_candidate_id)->vacancy_id;
            $data['status'] = 'scheduled';
            $data['created_by'] = Auth::id();
            $interview = Interview::create($data);

            if ($request->interviewers) {
                $interviewers = collect($request->interviewers)->map(fn($id) => ['employee_id' => $id])->toArray();
                $interview->interviewers()->createMany($interviewers);
            }

            $interview->applied_candidate->update(['status' => 'interview_scheduled']);

            DB::commit();
            return response()->json($interview, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(Interview $interview)
    {
        return $interview->load('applied_candidate', 'interviewers');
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
    public function update(InterviewRequest $request, Interview $interview)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['vacancy_id'] = AppliedCandidate::find($request->applied_candidate_id)->vacancy_id;
            $data['updated_by'] = Auth::id();
            $interview->update($data);

            if ($request->interviewers) {
                $interview->interviewers()->delete();
                $interviewers = collect($request->interviewers)->map(fn($id) => ['employee_id' => $id])->toArray();
                $interview->interviewers()->createMany($interviewers);
            }

            DB::commit();
            return response()->json($interview, 200);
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

    public function attended(Interview $interview)
    {
        try {
            $interview->update(['status' => 'attended']);
            $interview->applied_candidate->update(['status' => 'interview_attended']);
            return response()->json($interview, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function cancelled(Request $request, Interview $interview)
    {
        try {
            $interview->update([
                'status' => 'cancelled',
                'interview_remarks' => $request->remarks,
            ]);
            $interview->applied_candidate->update(['status' => 'no_show']);
            return response()->json($interview, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function passed(Interview $interview)
    {
        try {
            $interview->update(['status' => 'passed']);
            $interview->applied_candidate->update(['status' => 'interview_passed']);
            return response()->json($interview, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function failed(Request $request, Interview $interview)
    {
        try {
            $interview->update([
                'status' => 'failed',
                'interview_remarks' => $request->remarks,
            ]);
            $interview->applied_candidate->update(['status' => 'interview_failed']);
            return response()->json($interview, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function interviewers()
    {
        try {
            $interviewers = Employee::where('status', 1)
                ->whereIn('designation_id', function ($query) {
                    $query->select('id')
                        ->from('designations')
                        ->whereIn('hierarchy_level', config('common.interviewer_designation_hierarchy_levels'));
                })
                ->get();

            return response()->json($interviewers, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

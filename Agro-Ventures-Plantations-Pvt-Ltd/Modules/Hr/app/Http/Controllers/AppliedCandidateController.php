<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Hr\app\Http\Requests\AppliedCandidateRequest;
use Modules\Hr\app\Http\Requests\InterviewRequest;
use Modules\Hr\app\Models\AppliedCandidate;
use Modules\Hr\app\Models\Interview;

class AppliedCandidateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['store']);
        $this->middleware('permission:hr-recruitment-applied_candidates-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-recruitment-applied_candidates-shortlist', ['only' => ['shortlist']]);
        $this->middleware('permission:hr-recruitment-applied_candidates-reject', ['only' => ['reject']]);
        $this->middleware('permission:hr-recruitment-applied_candidates-interview', ['only' => ['interview']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return AppliedCandidate::with('vacancy.location')->get();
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
    public function store(AppliedCandidateRequest $request)
    {
        try {
            $data = $request->validated();
            if ($request->has('cv') && $request->has('cv_name')) {
                $originalName = str_replace(' ', '_', $request->cv_name);
                $base64File = $request->cv;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/recruitment/applied_candidate/cv/' . $filename;
                Storage::put($path, $decodedFile);
                $data['cv'] = $path;
            }
            if ($request->has('cover_letter') && $request->has('cover_letter_name')) {
                $originalName = str_replace(' ', '_', $request->cover_letter_name);
                $base64File = $request->cover_letter;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/recruitment/applied_candidate/cover_letter/' . $filename;
                Storage::put($path, $decodedFile);
                $data['cover_letter'] = $path;
            }
            $data['applied_date'] = now()->format('Y-m-d');
            $data['status'] = 'pending';
            $data['created_by'] = 1;
            AppliedCandidate::create($data);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('hr::show');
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

    public function shortlist(AppliedCandidate $applied_candidate)
    {
        try {
            $applied_candidate->update([
                'status' => 'shortlisted',
            ]);
            return response()->json($applied_candidate);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function reject(Request $request, AppliedCandidate $applied_candidate)
    {
        try {
            if ($applied_candidate->status === 'pending') {
                $status = 'not_shortlisted';
            } else if ($applied_candidate->status === 'interview_scheduled') {
                $status = 'no_show';
            } else if ($applied_candidate->status === 'interview_attended') {
                $status = 'interview_rejected';
            } else if ($applied_candidate->status === 'offer_extended') {
                $status = 'offer_declined';
            } else {
                $status = 'pending';
            }

            $applied_candidate->update([
                'status' => $status,
                'remarks' => $request->remarks,
            ]);
            return response()->json($applied_candidate);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function hire(AppliedCandidate $applied_candidate)
    {
        try {
            $applied_candidate->update([
                'status' => 'hired',
            ]);
            return response()->json($applied_candidate);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

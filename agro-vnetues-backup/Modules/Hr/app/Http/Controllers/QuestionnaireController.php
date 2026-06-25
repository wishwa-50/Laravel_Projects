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
use Modules\Hr\app\Http\Requests\QuestionnaireRequest;
use Modules\Hr\app\Models\Questionnaire;

class QuestionnaireController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-recruitment-define_questionaire-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-recruitment-define_questionaire-create', ['only' => ['store']]);
        $this->middleware('permission:hr-recruitment-define_questionaire-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-recruitment-define_questionaire-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Questionnaire::with('vacancy')->get();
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
    public function store(QuestionnaireRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $questionnaire = Questionnaire::create($data);
            DB::commit();
            return response()->json($questionnaire, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(Questionnaire $questionnaire)
    {
        return $questionnaire;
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
    public function update(QuestionnaireRequest $request, Questionnaire $questionnaire)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $questionnaire->update($data);
            DB::commit();
            return response()->json($questionnaire, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Questionnaire $questionnaire)
    {
        try {
            $questionnaire->update(['deleted_by' => Auth::id()]);
            $questionnaire->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

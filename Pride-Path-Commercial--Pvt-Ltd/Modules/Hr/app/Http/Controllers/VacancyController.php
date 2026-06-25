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
use Modules\Hr\app\Http\Requests\VacancyRequest;
use Modules\Hr\app\Models\Vacancy;

class VacancyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr-recruitment-vacancy-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-recruitment-vacancy-create', ['only' => ['store']]);
        $this->middleware('permission:hr-recruitment-vacancy-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-recruitment-vacancy-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Vacancy::with('company', 'location')->get();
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
    public function store(VacancyRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();

            if ($request->has('image') && $request->has('image_name')) {
                $originalName = $request->image_name;
                $base64File = $request->image;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/recruitment/vacancies/' . $filename;
                Storage::put($path, $decodedFile);
                $data['image'] = $path;
            }

            $data['created_by'] = Auth::id();
            $vacancy = Vacancy::create($data);
            DB::commit();
            return response()->json($vacancy, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(Vacancy $vacancy)
    {
        return $vacancy;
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
    public function update(VacancyRequest $request, Vacancy $vacancy)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();

            if ($request->has('image') && $request->has('image_name')) {
                $originalName = $request->image_name;
                $base64File = $request->image;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/recruitment/vacancies/' . $filename;
                Storage::put($path, $decodedFile);
                $data['image'] = $path;
            }

            $data['updated_by'] = Auth::id();
            $vacancy->update($data);

            DB::commit();
            return response()->json($vacancy, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacancy $vacancy)
    {
        try {
            $vacancy->update(['deleted_by' => Auth::id()]);
            $vacancy->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function vacancies()
    {
        try {
            $vacancy = Vacancy::with('company', 'location')->where('status', 1)->where('closing_date', '>=', date('Y-m-d'))->get();
            $company_logo = asset('build/images/Logo/logo.jpg');
            return response()->json([
                'vacancy' => $vacancy,
                'company_logo' => $company_logo
            ]);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

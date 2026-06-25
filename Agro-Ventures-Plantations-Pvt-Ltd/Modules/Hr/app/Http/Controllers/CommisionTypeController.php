<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\CommisionTypeRequest;
use Modules\Hr\app\Models\CommisionType;

class CommisionTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-operation-commision_type-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-operation-commision_type-create', ['only' => ['store']]);
        $this->middleware('permission:hr-operation-commision_type-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-operation-commision_type-delete', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        try {
            return CommisionType::with('company')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function store(CommisionTypeRequest $request)
    {

        DB::beginTransaction();
        try {
            $commision_type = CommisionType::create($request->all());

            DB::commit();
            return response()->json($commision_type, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show($id)
    {
        return CommisionType::findOrFail($id);
    }

    public function update(CommisionTypeRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $commision_type = CommisionType::findOrFail($id);
            $commision_type->update($request->all());

            DB::commit();
            return response()->json($commision_type, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            CommisionType::destroy($id);

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

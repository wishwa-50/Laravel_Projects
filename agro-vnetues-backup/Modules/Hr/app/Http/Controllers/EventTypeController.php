<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\EventTypeRequest;
use Modules\Hr\app\Models\EventType;

class EventTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-operation-event_type-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-operation-event_type-create', ['only' => ['store']]);
        $this->middleware('permission:hr-operation-event_type-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-operation-event_type-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        try {
            return EventType::with('company')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function store(EventTypeRequest $request)
    {

        DB::beginTransaction();
        try {
            $event_type = EventType::create($request->all());

            DB::commit();
            return response()->json($event_type, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show(EventType $event_type)
    {
        return response()->json($event_type, 200);
    }

    public function update(EventTypeRequest $request, EventType $event_type)
    {
        DB::beginTransaction();
        try {
            $event_type->update($request->all());

            DB::commit();
            return response()->json($event_type, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function destroy(EventType $event_type)
    {
        try {
            $event_type->delete();
            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

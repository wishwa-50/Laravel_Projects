<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\LifeCycleEventRequest;
use Modules\Hr\app\Models\EventType;
use Modules\Hr\app\Models\LifeCycleEvent;

class LifeCycleEventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-life_cycle_event-life_cycle_event-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-life_cycle_event-life_cycle_event-create', ['only' => ['store']]);
        $this->middleware('permission:hr-life_cycle_event-life_cycle_event-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-life_cycle_event-life_cycle_event-delete', ['only' => ['destroy']]);
        $this->middleware('permission:hr-life_cycle_event-life_cycle_event-approve', ['only' => ['approve']]);
        $this->middleware('permission:hr-life_cycle_event-life_cycle_event-reject', ['only' => ['reject']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return LifeCycleEvent::with('company', 'employee', 'event_type')->get();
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
    public function store(LifeCycleEventRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $type = LifeCycleEvent::create($data);
            DB::commit();
            return response()->json($type, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(LifeCycleEvent $lifeCycleEvent)
    {
        return $lifeCycleEvent->load('company', 'employee', 'event');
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
    public function update(LifeCycleEventRequest $request, LifeCycleEvent $lifeCycleEvent)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            $lifeCycleEvent->update($data);

            DB::commit();
            return response()->json($lifeCycleEvent, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LifeCycleEvent $lifeCycleEvent)
    {
        try {
            $lifeCycleEvent->update(['deleted_by' => Auth::id()]);
            $lifeCycleEvent->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function approve(LifeCycleEvent $lifeCycleEvent)
    {
        try {
            $lifeCycleEvent->status = 'approved';
            $lifeCycleEvent->approved_by = Auth::id();
            $lifeCycleEvent->save();

            $resignEventId = EventType::where('name', 'LIKE', '%esign%')->first()?->id;

            if ($lifeCycleEvent->event_type_id == $resignEventId) {
                $lifeCycleEvent->employee->status = 'inactive';
                $lifeCycleEvent->employee->resign_date = now();
                $lifeCycleEvent->employee->resign_reason = 'resignation';
                $lifeCycleEvent->employee->save();
            }

            return response()->json($lifeCycleEvent, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function reject(LifeCycleEvent $lifeCycleEvent)
    {
        try {
            $lifeCycleEvent->status = 'rejected';
            $lifeCycleEvent->rejected_by = Auth::id();
            $lifeCycleEvent->save();

            return response()->json($lifeCycleEvent, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

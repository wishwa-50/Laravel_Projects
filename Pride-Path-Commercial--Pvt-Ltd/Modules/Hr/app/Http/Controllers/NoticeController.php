<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Hr\app\Http\Requests\NoticeRequest;
use Modules\Hr\app\Models\Notice;

class NoticeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-notice-notice-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-notice-notice-create', ['only' => ['store']]);
        $this->middleware('permission:hr-notice-notice-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-notice-notice-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Notice::all();
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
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
    public function store(NoticeRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            if ($request->has('file') && $request->has('file_name')) {
                $originalName = $request->file_name;
                $base64File = $request->file;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/notice/' . $filename;
                Storage::put($path, $decodedFile);
                $data['file_path'] = $path;
            }
            $notice = Notice::create($data);
            DB::commit();
            return response()->json($notice, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(Notice $notice)
    {
        return $notice;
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
    public function update(NoticeRequest $request, Notice $notice)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            if ($request->has('file') && $request->has('file_name')) {
                $originalName = $request->file_name;
                $base64File = $request->file;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/notice/' . $filename;
                Storage::put($path, $decodedFile);
                $data['file_path'] = $path;
            }
            $notice->update($data);

            DB::commit();
            return response()->json($notice, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notice $notice)
    {
        try {
            $notice->update(['deleted_by' => Auth::id()]);
            $notice->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

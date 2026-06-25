<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Hr\app\Http\Requests\SettingRequest;
use Modules\Hr\app\Models\Setting;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-setting-setting-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-setting-setting-create', ['only' => ['store']]);
        $this->middleware('permission:hr-setting-setting-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-setting-setting-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            return Setting::with('company')->where('company_id', $request->company_id)->first();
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
    public function store(SettingRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();

            if ($request->has('logo') && $request->has('logo_name')) {
                $originalName = $request->logo_name;
                $base64File = $request->logo;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/settings/' . $filename;
                Storage::put($path, $decodedFile);
                $data['logo'] = $path;
            }

            $setting = Setting::updateOrCreate(['company_id' => $data['company_id']], $data);
            DB::commit();
            return response()->json($setting, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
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
}

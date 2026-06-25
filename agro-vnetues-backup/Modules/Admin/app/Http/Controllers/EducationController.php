<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\EducationRequest;
use Modules\Admin\app\Models\Education;
use Yajra\DataTables\Facades\DataTables;

class EducationController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-education-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-education-view|admin-common-education-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-education-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Education::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                         if (auth()->user()->can('admin-common-education-update')) {
                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                         }
                        return $buttons;
                    })
                    ->rawColumns(['action'])->make(true);
            }
            return view('admin::common.education');
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EducationRequest $request)
    {
        DB::beginTransaction();
        try {
//            $educationName = ['education'];
//            $input = $this->capitalizeFields($request->all(),$educationName);
            $education = $this->commonCreate($request->all(),Education::class);
            DB::commit();
            return response()->json(['message' => 'Education Created Successfully', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return Education::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EducationRequest $request, $id)
    {
        DB::beginTransaction();
        try {
//            $educationName = ['education'];
//            $input = $this->capitalizeFields($request->all(),$educationName);
            $education = $this->commonUpdate($id,$request->all(),Education::class);
            DB::commit();
            return response()->json(['message' => 'Education Updated Successfully', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}

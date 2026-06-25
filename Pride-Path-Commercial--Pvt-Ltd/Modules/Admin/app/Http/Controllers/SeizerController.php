<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Admin\app\Http\Requests\SeizerRequest;
use Modules\Admin\app\Models\Seizer;
use Yajra\DataTables\Facades\DataTables;

class SeizerController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-leasing-seizers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-leasing-seizers-view|admin-leasing-seizers-update|admin-leasing-seizers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-leasing-seizers-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-leasing-seizers-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Seizer::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                         if (auth()->user()->can('admin-leasing-seizers-view')) {
                             $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn m-1 btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                         }
                         if (auth()->user()->can('admin-leasing-seizers-update')) {
                             $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn m-1 btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                         }
                         if (auth()->user()->can('admin-leasing-seizers-delete')) {
                             $buttons .= '<button class="btn m-1 btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.seizers.destroy',$data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                         }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('admin::leasing.seizers');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
    public function store(SeizerRequest $request)
    {
        try {
            $data = $request->all();
            // $data['seizer_type'] = "company";
            if (($data['seizer_type'] === "personal")){
                $data['seizer_type'] = "personal";
            }else{
                $data['seizer_type'] = "company";
            }
            $vehicle = Seizer::create($data);
            if ($vehicle) {
                return response()->json(['message' => 'Seizers Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SeizerRequest $request, $id)
    {
        try {
            $data = $request->all();
            $data['seizer_type'] = "company";
            if (($data['seizer_type'] === "personal")) {
                $data['seizer_type'] = "personal";
            } else {
                $data['seizer_type'] = "company";
            }
            $vehicle = Seizer::find($id);
            $vehicle->update( $data);
            if ($vehicle) {
                return response()->json(['message' => 'Seizers Updated Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        try {
            $seizer = Seizer::findOrFail($id);
            $seizer->delete();
            return response()->json(['message' => 'success', 'status' => true],200);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'Cannot delete this record because it is referenced by other records.',
                    'status' => false
                ], 500);
            }
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}

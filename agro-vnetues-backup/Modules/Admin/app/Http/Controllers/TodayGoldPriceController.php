<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Http\Requests\TodayGoldPriceRequest;
use Modules\Admin\app\Models\TodayGoldPrice;
use Yajra\DataTables\Facades\DataTables;

class TodayGoldPriceController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-pawning-today_gold_prices-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-pawning-today_gold_prices-view', ['only' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = TodayGoldPrice::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('price', function ($data) {
                        return number_format($data->price, 2, '.', ',');
                    })
                    ->addColumn('date', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->addColumn('is_active', function ($data) {
                        return $data->is_active == 1 ? '<span class="badge bg-success">Active</span>':'<span class="badge bg-danger">Inactive</span>';
                    })
                    ->rawColumns(['is_active'])
                    ->make(true);
            }
            return view('admin::pawning.today_gold_prices');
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
    public function store(TodayGoldPriceRequest $request)
    {
        try {
            $data = TodayGoldPrice::latest('id')->first();
            if($data){
                $data->is_active = 0;
                $data->save();
            }
            $goldPrice= TodayGoldPrice::create($request->all());
            if($goldPrice){
                return response()->json(['message' => 'Today Gold Prices Created Successfully !', 'status' => true], 200);
            }else{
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
    public function update(Request $request, $id): RedirectResponse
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

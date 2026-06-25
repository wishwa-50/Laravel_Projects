<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\FixedAssetRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceDepreciationSchedule;
use Modules\Finance\app\Models\FinanceFixedAsset;
use Modules\Finance\app\Models\FinanceFixedAssetSubCategory;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteDetail;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceFixedAssetController extends Controller
{
    use FinanceGlTransactionTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-fixed_asset-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-fixed_asset-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-fixed_asset-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-fixed_asset-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-fixed_asset-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-fixed_asset-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceFixedAsset::with('branch', 'fa_sub_category', 'glCost', 'depreciations', 'accumilatedDepreciation');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('fa_sub_category', function ($data) {
                        return $data->fa_sub_category->name ?? '';
                    })
                    ->addColumn('gl_cost', function ($data) {
                        return $data->glCost->name ?? '';
                    })
                    ->addColumn('depreciation', function ($data) {
                        return $data->depreciations->name ?? '';
                    })
                    ->addColumn('accumilated_depreciation', function ($data) {
                        return $data->accumilatedDepreciation->name ?? '';
                    })
                    ->addColumn('last_depreciation_date', function ($data) {
                        return $data->last_depreciation_date ?? '-';
                    })
                    // ->addColumn('approved_by', function($data) {
                    //     if ($data->approve_status === 1) {
                    //         return $data->approved_user->name ?? '';
                    //     } elseif ($data->approve_status === 0) {
                    //         return $data->rejected_user->name ?? '';
                    //     } else {
                    //         return '';
                    //     }
                    // })
                    // ->addColumn('approved_date', function($data) {
                    //     if ($data->approve_status === 1) {
                    //         return $data->approved_date;
                    //     } elseif ($data->approve_status === 0) {
                    //         return $data->rejected_date;
                    //     } else {
                    //         return '';
                    //     }
                    // })
                    ->addColumn('status', function ($item) {
                        if ($item->status === 1) {
                            return '<span class="badge bg-success">Active</span>';
                        } elseif ($item->status === 0) {
                            return '<span class="badge bg-danger">Disposed</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-fixed_asset-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-fixed_asset-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-fixed_asset-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.fixed_asset.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        // if ($data->approve_status === null) {
                        //     if (auth()->user()->can('finance-finance-fixed_asset-approve')) {
                        //     $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                        //     }
                        //     if (auth()->user()->can('finance-finance-fixed_asset-reject')) {
                        //     $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                        //     }
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $grn_items = FinanceGoodsReceivedNoteDetail::with('item')->whereDoesntHave('fixed_asset')
                ->whereHas('item', function ($query) {
                    $query->where('product_type', 4);
                })
                ->pluck('item_id')->toArray();
            $items = FinanceProduct::whereIn('id', $grn_items)->get();
            $fa_sub_categories = FinanceFixedAssetSubCategory::all();
            $costGls = $this->getGlMapping('fixedAsset', 'costGls');
            $depreciationsGls = $this->getGlMapping('fixedAsset', 'depreciationsGls');
            $accumilatedDepreciationsGl = $this->getGlMapping('fixedAsset', 'accumilatedDepreciationsGl');
            return view('finance::fixed_asset', compact('branches', 'fa_sub_categories', 'costGls', 'items', 'depreciationsGls', 'accumilatedDepreciationsGl'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FixedAssetRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $grn_item = FinanceGoodsReceivedNoteDetail::with('item')->whereDoesntHave('fixed_asset')
                ->whereHas('item', function ($query) {
                    $query->where('product_type', 4);
                })
                ->where('item_id', $request->item_id)
                ->first();

            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $fixed_asset = new FinanceFixedAsset();
            $fixed_asset->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $fixed_asset->name = $request->name;
            $fixed_asset->item_id  = $request->item_id;
            $fixed_asset->grn_item_id = $grn_item->id;
            $fixed_asset->sub_category_id = $request->sub_category_id;
            $fixed_asset->qty = $request->qty;
            $fixed_asset->cost_amount = $request->cost_amount;
            $fixed_asset->purchase_date = $request->purchase_date;
            $fixed_asset->depreciation_method = $request->depreciation_method;
            $fixed_asset->life_time = $request->life_time;
            $fixed_asset->depreciation_amount = $request->depreciation_amount;
            $fixed_asset->gl_cost_id = $request->gl_cost_id;
            $fixed_asset->ref_no = $ref_no;
            $fixed_asset->depreciation_id = $request->depreciation_id;
            $fixed_asset->accumilated_depreciation_id = $request->accumilated_depreciation_id;
            $fixed_asset->created_by = Auth::user()->id;
            $fixed_asset->created_date = now()->format('Y-m-d H:i:s');
            $fixed_asset->save();


            // $this->scheduleDepreciation($fixed_asset);

            DB::commit();
            return response()->json(['message' => 'Successfully Created Fixed Asset', 'status' => true]);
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
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FixedAssetRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $fixed_asset = FinanceFixedAsset::find($id);
            $fixed_asset->update([
                'branch_id' => $request->branch_id ?? Auth::user()->branch_id,
                'item_id' => $request->item_id ?? $fixed_asset->item_id,
                'name' => $request->name,
                'sub_category_id' => $request->sub_category_id,
                'qty' => $request->qty,
                'cost_amount' => $request->cost_amount,
                'purchase_date' => $request->purchase_date,
                'depreciation_method' => $request->depreciation_method,
                'life_time' => $request->life_time,
                'depreciation_amount' => $request->depreciation_amount,
                'gl_cost_id' => $request->gl_cost_id,
                'depreciation_id' => $request->depreciation_id,
                'accumilated_depreciation_id' => $request->accumilated_depreciation_id,
                'updated_by' => Auth::user()->id,
                'updated_date' => now(),
            ]);

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Fixed Asset', 'status' => true]);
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
        try {
            $fixed_asset = FinanceFixedAsset::find($id);
            $fixed_asset->deleted_by = Auth::user()->id;
            $fixed_asset->save();
            $fixed_asset->delete();

            if ($fixed_asset) {
                return response()->json(['message' => 'Successfully Deleted Fixed Asset', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    // public function approve($id)
    // {
    //     try {
    //         $fixed_asset = FinanceFixedAsset::find($id);
    //         $fixed_asset->approve_status = 1;
    //         $fixed_asset->approved_by = Auth::user()->id;
    //         $fixed_asset->approved_date = now();
    //         $fixed_asset->save();

    //         return response()->json(['message' => 'Successfully Approved Fixed Asset', 'status' => true]);
    //     } catch (\Throwable $th) {
    //         return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
    //     }
    // }

    // public function reject($id)
    // {
    //     try {
    //         $fixed_asset = FinanceFixedAsset::find($id);
    //         $fixed_asset->approve_status = 0;
    //         $fixed_asset->rejected_by = Auth::user()->id;
    //         $fixed_asset->rejected_date = now();
    //         $fixed_asset->save();

    //         return response()->json(['message' => 'Successfully Rejected Fixed Asset', 'status' => true]);
    //     } catch (\Throwable $th) {
    //         return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
    //     }
    // }

    public function get_sub_category(Request $request)
    {
        try {
            $sub_categories = FinanceFixedAssetSubCategory::where('main_category', $request->main_category_id)->get();
            return response()->json($sub_categories);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    private function scheduleDepreciation($fixedAsset)
    {
        try {
            $depreciation_method = $fixedAsset->depreciation_method;
            $depreciationAmount = $this->calculateDepreciation($depreciation_method, $fixedAsset);
            $purchaseDate = now();

            switch ($depreciation_method) {
                case "1":
                    for ($i = 1; $i <= $fixedAsset->life_time; $i++) {
                        FinanceDepreciationSchedule::create([
                            'asset_id' => $fixedAsset->id,
                            'depreciation_amount' => $depreciationAmount[$i - 1],
                            'depreciation_date' => $purchaseDate->copy()->addMonths($i)
                        ]);
                    }
                    break;
                case "2":
                    for ($i = 1; $i <= $fixedAsset->life_time; $i++) {
                        FinanceDepreciationSchedule::create([
                            'asset_id' => $fixedAsset->id,
                            'depreciation_amount' => $depreciationAmount,
                            'depreciation_date' => $purchaseDate->copy()->addMonths($i)
                        ]);
                    }
                    break;
                default:
                    throw new \Exception("Unknown depreciation method.");
            }
        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage());
        }
    }

    public function calculateDepreciation($depreciation_method, $fixedAsset)
    {
        $purchase_price = $fixedAsset->cost_amount;
        $salvage_value = $fixedAsset->depreciation_amount;
        $useful_life = $fixedAsset->life_time;

        switch ($depreciation_method) {
            case "1":
                return $this->calculateDecliningBalanceDepreciation($purchase_price, $salvage_value, $useful_life);
            case "2":
                return $this->calculateStraightLineDepreciation($purchase_price, $salvage_value, $useful_life);
            default:
                throw new \Exception("Unknown depreciation method.");
        }
    }

    public function calculateStraightLineDepreciation($purchase_price, $salvage_value, $useful_life)
    {
        $depreciableAmount = $purchase_price - $salvage_value;
        return $depreciableAmount / $useful_life;
    }

    public function calculateDecliningBalanceDepreciation($purchase_price, $salvage_value, $useful_life)
    {
        $bookValue = $purchase_price;
        $depreciationAmounts = [];

        // Calculate the expression: (1 - (s / c)^(1/n)) * 100
        $ratio = $salvage_value / $purchase_price;
        $nthRoot = pow($ratio, 1 / $useful_life);
        $rate = (1 - $nthRoot);

        for ($month = 1; $month <= $useful_life; $month++) {
            $depreciation = $bookValue * $rate;
            $depreciationAmounts[] = $depreciation;
            $bookValue -= $depreciation;

            if ($bookValue < $salvage_value) {
                $depreciationAmounts[] = $bookValue - $salvage_value;
                break;
            }
        }

        return $depreciationAmounts;
    }
}

<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\GroupLoan\app\Http\Requests\SavingProductRequest;
use Modules\GroupLoan\app\Models\SavingProduct;
use Modules\GroupLoan\app\Models\SavingProductGlMapping;
use Yajra\DataTables\DataTables;

class SavingProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-saving-saving_product-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-saving-saving_product-view|micro_loan-saving-saving_product-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-saving-saving_product-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:micro_loan-saving-saving_product-reject', ['only' => ['reject']]);
        $this->middleware('permission:micro_loan-saving-saving_product-approve', ['only' => ['approve']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = SavingProduct::with('created_by', 'approved_user', 'glAccounts')->latest();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        $badge = 'bg-secondary';
                        $status = $data->status;
                        switch ($status) {
                            case 'pending':
                                $badge = 'bg-warning';
                                break;
                            case 'approved':
                                $badge = 'bg-success';
                                break;
                            case 'rejected':
                                $badge = 'bg-danger';
                                break;
                            case 'deleted':
                                $badge = 'bg-danger';
                                break;
                            default:
                                $badge = 'bg-secondary';
                        }
                        return '<span class="badge ' . $badge . '" style="text-transform: capitalize;">' . $data->status . '</span>';
                    })
                    ->addColumn('approved_by', function ($data) {
                        return $data->approved_user ? $data->approved_user->name : '-';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->status != "approved" && auth()->user()->can('micro_loan-saving-saving_product-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btnEdit " data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        if (auth()->user()->can('micro_loan-saving-saving_product-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btnView" data-data=\'' . json_encode($data) . '\'><i class="ri ri-file-list-fill"></i></button> ';
                        }
                        // if ($data->status != "approved" && auth()->user()->can('micro_loan-saving-saving_product-delete')) {
                        //     $buttons .= '<button class="btn btn-danger btn-sm btn-delete m-1" onclick="handleDelete(\'' . route('group_loan.saving_product.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        // }
                        if ($data->status != "approved" && auth()->user()->can('micro_loan-saving-saving_product-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#productApprovalModal" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode($data->id) . '\'><i class="ri-check-line"></i></button> ';
                        }
                        if (auth()->user()->can('micro_loan-saving-saving_product-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#productCancelModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'><i class="ri-close-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            $glCategories = FinanceCategory::all();
            $glAccounts = FinanceChartOfAccount::all();
            $items = FinanceEntryPostingCategory::where('is_saving', 1)->get();
            return view('grouploan::SavingProduct.index', compact('glCategories', 'glAccounts', 'items'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SavingProductRequest $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['created_by'] = auth()->user()->id;
            $product = SavingProduct::create($input);
            if ($request->entry_posting_id) {
                foreach ($request->entry_posting_id as $key => $value) {
                    $productGLMapping = SavingProductGlMapping::create([
                        'product_id' => $product->id,
                        'entry_posting_id' => $value,
                        'gl_category_id' => $request->gl_category[$key],
                        'gl_id' => $request->gl_account[$key],
                        'status' => 1,
                        'created_by' => Auth::id(),
                    ]);
                }
            }
            DB::commit();
            if ($product) {
                return response()->json(['message' => 'Product Created Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SavingProductRequest $request, $id)
    {

        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $product = SavingProduct::find($id);
            $product->update($input);
            if ($request->entry_posting_id) {
                foreach ($request->entry_posting_id as $key => $value) {
                    $productGLMapping = SavingProductGlMapping::updateOrCreate([
                        'product_id' => $product->id,
                        'entry_posting_id' => $value,
                    ],[
                        'gl_category_id' => $request->gl_category[$key],
                        'gl_id' => $request->gl_account[$key],
                        'is_npl' => 0,
                        'status' => 1,
                        'created_by' => Auth::id(),
                    ]);
                }
            }
            DB::commit();
            if ($product) {
                return response()->json(['message' => 'Product updated Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function approve(Request $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['approved_by'] = auth()->user()->id;
            $input['status'] = 'approved';
            $product = SavingProduct::find($request->approved_product_id);
            $product->update($input);
            DB::commit();
            if ($product) {

                return response()->json(['message' => 'Product approved Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['rejected_by'] = auth()->user()->id;
            $input['status'] = 'rejected';
            $product = SavingProduct::find($request->reject_product_id);
            $product->update($input);
            DB::commit();
            if ($product) {
                return response()->json(['message' => 'Product reject Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSavingData()
    {
        try {
            $products = SavingProduct::where('status', 'approved')
                ->select('id', 'name')
                ->get();

            return response()->json([
                'products' => $products,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCustomers(Request $request)
    {
        try {
            $search = $request->input('q'); // Query string for search
            $customers = Customer::where('status', 'active')
                ->select('id', 'name_with_initial', 'nic')
                ->when($search, function ($query, $search) {
                    $query->where('name_with_initial', 'like', '%' . $search . '%')
                        ->orWhere('nic', 'like', '%' . $search . '%');
                })
                ->limit(50) // Limit the number of results
                ->get();

            return response()->json($customers);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }

    }

    public function getCustomer($id){
        try {
            return Customer::where('status', 'active')->where('id', $id)->first();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getProduct($id){
        try {
            return SavingProduct::where('status','approved')->where('id', $id)->first();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}

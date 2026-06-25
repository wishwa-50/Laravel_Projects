<?php

namespace Modules\Customer\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ImageUpload;
use App\Traits\PdfUpload;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Titles;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\Customer\app\Http\Requests\CustomerInquiryApprovedRequest;
use Modules\Customer\app\Http\Requests\CustomerInquiryRejectdRequest;
use Modules\Customer\app\Http\Requests\CustomerInquiryRequest;
use Modules\Customer\app\Models\Customer;
use Modules\Customer\app\Models\CustomerInquiry;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Yajra\DataTables\Facades\DataTables;

class CustomerInquiryController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    use PdfUpload, ImageUpload;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-inquiry-inquiry-create', ['only' => ['create', 'index', 'store']]);
        $this->middleware('permission:customer-inquiry-inquiry-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:customer-inquiry-inquiry-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customer-inquiry-inquiry-approve', ['only' => ['approve']]);
        $this->middleware('permission:customer-inquiry-inquiry-reject', ['only' => ['reject']]);
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = CustomerInquiry::with('branch', 'center', 'created_by')
                        ->where('status', 'pending');
                } else {
                    $data = CustomerInquiry::with('branch', 'center', 'created_by')
                        ->where('branch_id', auth()->user()->branch_id)
                        ->where('status', 'pending');
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('inquiry_type', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->inquiry_type . "</span>";
                    })

                    ->addColumn('image', function ($data) {
                        if ($data->image) {
                            $imageUrl = asset('storage/' . $data->image);
                            return '<a href="' . $imageUrl . '" target="_blank">
                                        <img src="' . $imageUrl . '" class="img-thumbnail" style="width: 50px; height: 50px;">
                                    </a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No Image</span>';
                    })
                    ->addColumn('pdf', function ($data) {
                        if ($data->pdf_file) {
                            $pdfUrl = asset('storage/' . $data->pdf_file);
                            return '<a href="' . $pdfUrl . '" target="_blank" class="btn btn-sm btn-primary">View PDF</a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No PDF</span>';
                    })

                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'approved':
                                return '<span class="badge badge-border text-capitalize bg-success">Approved</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'rejected':
                                return '<span class="badge badge-border text-capitalize bg-danger">Rejected</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('marital', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->marital_status . "</span>";
                    })


                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->status == 'pending' || $data->status == 'rejected') {
                            if (auth()->user()->can('customer-inquiry-inquiry-view')) {
                                $buttons .= '<button class="btn btn-sm btn-info btnView m-1" id="btnView" data-data=\'' . json_encode($data) . '\'>';
                                $buttons .= '<i class="ri ri-newspaper-fill"></i></button> ';
                            }
                            if (auth()->user()->can('customer-inquiry-inquiry-edit')) {
                                $buttons .= '<button class="btn btn-sm btn-warning btnEdit m-1" id="btnEdit" data-data=\'' . json_encode($data) . '\'>';
                                $buttons .= '<i class="ri-edit-2-line"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status', 'marital', 'image', 'pdf', 'inquiry_type'])
                    ->make(true);
            }

            return view('customer::customer.inquiry.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerInquiryRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->all();
            $customer = Customer::whereRaw('LOWER(nic) = ?', [strtolower($request->nic)])->first();
            $message = 'Customer Inquiry Successfully !';
            if ($customer) {
                $facility_exist_business = BusinessLoanFacilityDetails::where('customer_id', $customer->id)->whereIn('facility_status', ['pending', 'activated', 'matured'])->exists();
                if ($facility_exist_business) {
                    $message = 'Customer Already Have a ' . ucfirst(str_replace('_', ' ', $request->inquiry_type)) . ' Facility';
                }
                $facility_exist_micro = GroupLoanFacilityDetail::where('customer_id', $customer->id)->whereIn('facility_status', ['pending', 'activated', 'matured'])->exists();
                if ($facility_exist_micro) {
                    $message ='Customer Already Have a ' . ucfirst(str_replace('_', ' ', $request->inquiry_type)) . ' Facility';
                }
            }

            $inquiry = CustomerInquiry::where('nic', strtolower($request->nic))
                ->where('status', 'pending')
                ->first();

            if ($inquiry) {
                return response()->json(['message' => 'Customer Inquiry Already Exist !', 'status' => false], 500);
            }

            $data['branch_id'] = $request->branch_id;
            $data['created_by'] = Auth::id();

            if ($customer) {
                $data['is_customer'] = true;
            }
            if ($request->hasFile('image')) {
                $data['image'] = $this->save_image($request->file('image'), 'inquiries', null);
            }

            if ($request->hasFile('pdf_file')) {
                $data['pdf_file'] = $this->save_pdf($request->file('pdf_file'), 'inquiries', null);
            }

            CustomerInquiry::create($data);
            DB::commit();
            return response()->json(['message' =>  $message, 'customer' => $data, 'status' => true], 200);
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
        return view('customer::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('customer::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerInquiryRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $data = $request->all();
            $inquiry = CustomerInquiry::findOrFail($id);

            if ($request->hasFile('image')) {
                $data['image'] = $this->save_image($request->file('image'), 'inquiries',  $inquiry->image);
            }
            if ($request->hasFile('pdf_file')) {
                $data['pdf_file'] = $this->save_pdf($request->file('pdf_file'), 'inquiries', $inquiry->pdf_file);
            }

            $inquiry->update($data);
            DB::commit();
            return response()->json(['message' => 'Customer Inquiry Updated Successfully !', 'status' => true], 200);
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

    public function get_inquiry_master_data()
    {
        try {
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::get(['id', 'name', 'code']);
                $users =  User::whereNotIn('id', [1])->get(['id', 'name']);
            } else {
                $branches = Branch::where('id', $user->branch_id)->get(['id', 'name', 'code']);
                $users =  User::whereNotIn('id', [1])->where('branch_id', $user->branch_id)->get(['id', 'name']);
            }
            $data = [
                'branches' => $branches,
                'titles' => Titles::get(['id', 'title']),
                'users' => $users
            ];
            return  $data;
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
        }
    }

    public function get_center_by_branch($id)
    {
        try {
            $centers = GroupLoanCenter::where('branch_id', $id)->get(['id', 'center_name']);
            return response()->json(['status' => true, 'centers' => $centers]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
        }
    }


    public function get_inquiry_data(Request $request)
    {

        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = CustomerInquiry::with('branch', 'center', 'created_by')
                        ->where('status', 'pending');
                } else {
                    $data = CustomerInquiry::with('branch', 'center', 'created_by')
                        ->where('branch_id', auth()->user()->branch_id)
                        ->where('status', 'pending');
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })

                    ->addColumn('inquiry_type', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->inquiry_type . "</span>";
                    })
                    ->addColumn('image', function ($data) {
                        if ($data->image) {
                            $imageUrl = asset('storage/' . $data->image);
                            return '<a href="' . $imageUrl . '" target="_blank">
                                            <img src="' . $imageUrl . '" class="img-thumbnail" style="width: 50px; height: 50px;">
                                        </a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No Image</span>';
                    })
                    ->addColumn('pdf', function ($data) {
                        if ($data->pdf_file) {
                            $pdfUrl = asset('storage/' . $data->pdf_file);
                            return '<a href="' . $pdfUrl . '" target="_blank" class="btn btn-sm btn-primary">View PDF</a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No PDF</span>';
                    })

                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'approved':
                                return '<span class="badge badge-border text-capitalize bg-success">Approved</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'rejected':
                                return '<span class="badge badge-border text-capitalize bg-danger">Rejected</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('marital', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->marital_status . "</span>";
                    })


                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->status == 'pending' || $data->status == 'rejected') {
                            if (auth()->user()->can('customer-inquiry-inquiry-view')) {
                                $buttons .= '<button class="btn btn-sm btn-info btnView m-1" id="btnView" data-data=\'' . json_encode($data) . '\'>';
                                $buttons .= '<i class="ri ri-newspaper-fill"></i></button> ';
                            }
                            if (auth()->user()->can('customer-inquiry-inquiry-reject')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#inquiryCancelModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=' . $data->id . '><i class="ri-close-line"></i></button> ';
                            }
                        }
                        if (auth()->user()->can('customer-inquiry-inquiry-approve') && $data->status == 'pending') {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#inquiryApprovalModal" class="btn btn-success btn-sm btn-approve my-1" data-id=' . $data->id . '  data-amount=' . $data->request_facility_amount . '><i class="ri-check-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status', 'marital', 'image', 'pdf', 'inquiry_type'])
                    ->make(true);
            }
            return view('customer::customer.inquiry.inquiry_list');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function approve(CustomerInquiryApprovedRequest $request)
    {
        DB::beginTransaction();
        try {
            $inquiry = CustomerInquiry::findOrFail($request->inquiry_id);
            $inquiry->approved_by = Auth::id();
            $inquiry->approved_date = now();
            $inquiry->approved_facility_amount = $request->facility_amount;
            $inquiry->status = 'approved';
            $inquiry->save();
            DB::commit();
            return response()->json(['message' => 'Inquiry Approved Successfully!', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject(CustomerInquiryRejectdRequest $request)
    {
        DB::beginTransaction();
        try {
            $inquiry = CustomerInquiry::findOrFail($request->inquiry_id);
            $inquiry->status = 'rejected';
            $inquiry->rejected_by = Auth::user()->id;
            $inquiry->rejected_date = now();
            $inquiry->rejected_reason = $request->rejected_reason;
            $inquiry->save();
            DB::commit();
            return response()->json(['message' => 'Inquiry Rejected Successfully!', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function customers()
    {
        try {
            if (auth()->user()->hasRole('super_admin')) {
                $data = CustomerInquiry::where('taken_customer', false)
                    ->where('status', 'approved');
            } else {
                $data = CustomerInquiry::where('taken_customer', false)->where('status', 'approved');
            }

            return response()->json(['inquiry_customers' => $data->get(), 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function get_customer_by_nic(Request $request)
    {
        $nic = $request->nic;
        $code = $request->code;
        try {
            $customer = Customer::whereRaw('LOWER(nic) = ?', [strtolower($nic)])->first();


            if ($nic) {

                $customer = Customer::whereRaw('LOWER(nic) = ?', [strtolower($nic)])->first();
            }
            if ($code) {
                $customer = Customer::where('code', $code)->first();
            }
            if (!$customer) {
                return response()->json(['message' => 'Customer not found', 'status' => false], 404);
            }

            if ($customer->status === 'blacklist') {
                return response()->json(['message' => 'Customer is blacklisted', 'status' => false], 400);
            }

            return response()->json(['customer' => $customer, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_inquiry_deails(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('to')) {
                    $dates = explode(' to ', $request->to);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                        $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                    } else {
                        // Only one date is provided
                        $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                        $endDate = Carbon::parse($dates[0])->endOfDay()->format('Y-m-d'); // Set endDate to startDate
                    }
                }

                // dd($request->user_id);
                $data = CustomerInquiry::with('branch', 'center', 'created_by', 'approved_by', 'rejected_by')
                    ->when(!auth()->user()->hasRole('super_admin'), function ($query) {
                        // Restrict non-super_admin users to their branch
                        $query->where('branch_id', auth()->user()->branch_id);
                    })
                    ->when(request('branch_id'), function ($query, $branchId) {
                        $query->where('branch_id', $branchId);
                    })
                    ->when(request('inquiry_type'), function ($query, $inquiryType) {
                        $query->where('inquiry_type', $inquiryType);
                    })
                    ->when(request('nic'), function ($query, $nic) {
                        $query->where('nic', 'like', "%$nic%");
                    })
                    ->when(request('user_id'), function ($query, $userId) {
                        $query->where('created_by', $userId);
                    })
                    ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('created_at', [$startDate, $endDate]);
                    });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('inquiry_type', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->inquiry_type . "</span>";
                    })
                    ->addColumn('image', function ($data) {
                        if ($data->image) {
                            $imageUrl = asset('storage/' . $data->image);
                            return '<a href="' . $imageUrl . '" target="_blank">
                                            <img src="' . $imageUrl . '" class="img-thumbnail" style="width: 50px; height: 50px;">
                                        </a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No Image</span>';
                    })
                    ->addColumn('pdf', function ($data) {
                        if ($data->pdf_file) {
                            $pdfUrl = asset('storage/' . $data->pdf_file);
                            return '<a href="' . $pdfUrl . '" target="_blank" class="btn btn-sm btn-primary">View PDF</a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No PDF</span>';
                    })

                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'approved':
                                return '<span class="badge badge-border text-capitalize bg-success">Approved</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'rejected':
                                return '<span class="badge badge-border text-capitalize bg-danger">Rejected</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('marital', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->marital_status . "</span>";
                    })


                    ->addColumn('action', function ($data) {
                        $buttons = '';

                        $buttons .= '<button class="btn btn-sm btn-info btnView m-1" id="btnView" data-data=\'' . json_encode($data) . '\'>';
                        $buttons .= '<i class="ri ri-newspaper-fill"></i></button> ';

                        return $buttons;
                    })
                    ->rawColumns(['action', 'status', 'marital', 'image', 'pdf', 'inquiry_type'])
                    ->make(true);
            }
            return view('customer::customer.inquiry.inquiry_details');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function inquiry_reject(Request $request)
    {
        try {
            if ($request->ajax()) {
                // dd($request->user_id);
                $data = CustomerInquiry::with('branch', 'center', 'created_by', 'approved_by')
                    ->where('status', 'approved')
                    ->when(!auth()->user()->hasRole('super_admin'), function ($query) {
                        // Restrict non-super_admin users to their branch
                        $query->where('branch_id', auth()->user()->branch_id);
                    })
                    ->when(request('branch_id'), function ($query, $branchId) {
                        $query->where('branch_id', $branchId);
                    })
                    ->when(request('inquiry_type'), function ($query, $inquiryType) {
                        $query->where('inquiry_type', $inquiryType);
                    })
                    ->when(request('nic'), function ($query, $nic) {
                        $query->where('nic', 'like', "%$nic%");
                    })
                    ->when(request('user_id'), function ($query, $userId) {
                        $query->where('created_by', $userId);
                    });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('inquiry_type', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->inquiry_type . "</span>";
                    })
                    ->addColumn('image', function ($data) {
                        if ($data->image) {
                            $imageUrl = asset('storage/' . $data->image);
                            return '<a href="' . $imageUrl . '" target="_blank">
                                            <img src="' . $imageUrl . '" class="img-thumbnail" style="width: 50px; height: 50px;">
                                        </a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No Image</span>';
                    })
                    ->addColumn('pdf', function ($data) {
                        if ($data->pdf_file) {
                            $pdfUrl = asset('storage/' . $data->pdf_file);
                            return '<a href="' . $pdfUrl . '" target="_blank" class="btn btn-sm btn-primary">View PDF</a>';
                        }
                        return '<span class="badge badge-border text-capitalize bg-secondary">No PDF</span>';
                    })

                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'approved':
                                return '<span class="badge badge-border text-capitalize bg-success">Approved</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'rejected':
                                return '<span class="badge badge-border text-capitalize bg-danger">Rejected</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('marital', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->marital_status . "</span>";
                    })


                    ->addColumn('action', function ($data) {
                        $buttons = '';

                        $buttons .= '<button class="btn btn-sm btn-info btnView m-1" id="btnView" data-data=\'' . json_encode($data) . '\'>';
                        $buttons .= '<i class="ri ri-newspaper-fill"></i></button> ';

                        if (auth()->user()->can('customer-inquiry-inquiry-reject') && $data->status == 'approved') {
                            $buttons .= '<button data-bs-toggle="modal" data-bs-target="#inquiryCancelModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=' . $data->id . '><i class="ri-close-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status', 'marital', 'image', 'pdf', 'inquiry_type'])
                    ->make(true);
            }
            return view('customer::customer.inquiry.inquiry_reject');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}

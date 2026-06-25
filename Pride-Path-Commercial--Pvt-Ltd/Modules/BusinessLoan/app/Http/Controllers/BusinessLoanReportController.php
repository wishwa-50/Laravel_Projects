<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use App\Traits\ArrearsCalculations;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use App\Exports\BusinessLoan\BusinessLoanDueExport;
use App\Exports\BusinessLoan\BusinessLoanCBSLExport;
use App\Models\User;
use Modules\BusinessLoan\app\Models\BusinessLoanRoute;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Traits\GetBusinessLoanSchedule;
use Modules\BusinessLoan\Exports\BusinessLoanParReportExport;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\BusinessLoan\app\Resources\BusinessLoanDueResource;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityHasGuarantor;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\BusinessLoan\app\Models\BusinessLoanSettlementAndRebate;


class BusinessLoanReportController extends Controller
{
    use GetBusinessLoanSchedule, ArrearsCalculations;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-report-customer_detail-view', ['only' => ['bl_customer_report']]);
        $this->middleware('permission:business_loan-report-family_detail-view', ['only' => ['bl_customer_familiy_details_report']]);
        $this->middleware('permission:business_loan-report-guarantor_detail-view', ['only' => ['bl_guarantor_details_report']]);
        $this->middleware('permission:business_loan-report-loan_detail-view', ['only' => ['bl_facility_details_report']]);
        $this->middleware('permission:business_loan-report-facility_charge-view', ['only' => ['bl_facility_charges_report']]);
        $this->middleware('permission:business_loan-report-ledger_card-view', ['only' => ['bl_ladger_card']]);
        $this->middleware('permission:business_loan-report-area_detail-view', ['only' => ['bl_areas_details']]);
        $this->middleware('permission:business_loan-report-portfolio_detail-view', ['only' => ['bl_portfolio_details']]);
    }
    public function index()
    {
        return view('businessloan::index');
    }

    public function bl_ladger_card(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->facility_code) {
                    $query = BusinessLoanPaymentTransactionSummery::with('facility.customer', 'created_by', 'receipt')
                        ->whereIn('status', ['confirm', 'reject'])
                        // ->branchFilter($request->branch_id)
                        ->when($request->filled('branch_id'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('date', '>=', $request->from);
                        })
                        ->when($request->filled('to'), function ($query) use ($request) {
                            $query->whereDate('date', '<=', $request->to);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })

                    ->rawColumns([])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Ladger_card.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_customer_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                            $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                        }
                    }
                    $query = BusinessLoanFacilityDetails::with('customer.branch', 'customer.title', 'customer.province.district', 'customer.gsd', 'customer.city', 'created_by')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->whereDate('created_at', '>=', $request->from);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereHas('customer', function ($query) use ($startDate, $endDate) {
                                $query->whereBetween('created_at', [$startDate, $endDate]);
                            });
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('image', function ($query) {
                        $imageUrl = asset('storage/' . $query->customer->image);
                        $html = '<div class="image-zoom-container">';
                        $html .= '<img src="' . $imageUrl . '" alt="Image" class="avatar-sm rounded-circle enlarge-on-hover">';
                        $html .= '</div>';
                        return $html;
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['image', 'action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Customer.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function settlement_and_rebate_report(Request $request)
    {
       try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('to')) {
                    $dates = explode(' to ', $request->to);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay();
                        $endDate = Carbon::parse($dates[1])->endOfDay();
                    }
                }
                // if (auth()->user()->hasRole('super_admin')) {
                //     $data = BusinessLoanSettlementAndRebate::with('facility.customer', 'request_user');
                // } else {
                //     //                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                //     $data = BusinessLoanSettlementAndRebate::with('facility.customer', 'request_user')->whereHas('facility.customer', function ($q) {
                //         $q->where('branch_id', auth()->user()->branch_id);
                //     });
                // }
                // $query = BusinessLoanSettlementAndRebate::with('facility.customer', 'request_user');
                // dd($query->get());
                if ($request->branch_id || $request->facility_code || $request->customer_code || $request->filled('to')) {
                    $query = BusinessLoanSettlementAndRebate::with('facility.customer', 'request_user')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        // ->when($request->filled('route_code'), function ($query) use ($request) {
                        //     $query->where('route_id', $request->route_code);
                        // })
                        // ->when($request->filled('facility_code'), function ($query) use ($request) {
                        //     $query->where('facility_code', $request->facility_code);
                        // })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $query = BusinessLoanSettlementAndRebate::with('facility.customer', 'request_user')->whereHas('facility.customer', function ($q) {
                        $q->where('branch_id', auth()->user()->branch_id);
                    });
                }
                               
                //TODO:  methana thamai patan ganna ona thana
                return DataTables::of($query)
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-operation-settlement_and_rebate-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        //  if (auth()->user()->can('micro_loan-application-customer_family_detail-update')) {
                        // $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';
                        //  }
                        // if (auth()->user()->can('delete-user')) {
                        // if($data->status==1)
                        // $buttons .= '<button class="btn btn-danger btn-sm btn-delete my-1" onclick="handleBlacklist(\''. route('customer.blacklist', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })">Blacklist</button>';
                        // }
                        return $buttons;
                    })
                    ->addColumn('status', function ($query) {
                        $statusLabels = [
                            'pending' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        $statusText = ucfirst($query->status);
                        $statusClass = $statusLabels[$query->status] ?? 'secondary';
                        return "<span class=\"badge bg-$statusClass\">$statusText</span>";
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.SettlementAndRebate.index',['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
            //throw $th;
        }
        
    }

    public function bl_customer_familiy_details_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        }
                    }

                    $query = BusinessLoanFacilityDetails::with(
                        'customer.bl_family_details.relationship',
                        'route',
                        'created_by',
                        'customer.bl_family_details.education',
                        'customer.bl_family_details',
                        'customer.bl_family_details.occupation'
                    )
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereHas('customer.bl_family_details', function ($query) use ($startDate, $endDate) {
                                $query->whereBetween('created_at', [$startDate, $endDate]);
                            });
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('image', function ($query) {
                        $imageUrl = asset('storage/' . $query->customer->image);
                        $html = '<div class="image-zoom-container">';
                        $html .= '<img src="' . $imageUrl . '" alt="Image" class="avatar-sm rounded-circle enlarge-on-hover">';
                        $html .= '</div>';
                        return $html;
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['image', 'action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Customer.family_ndex', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_facility_details_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('to')) {
                    $dates = explode(' to ', $request->to);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay();
                        $endDate = Carbon::parse($dates[1])->endOfDay();
                    }
                }
                if ($request->branch_id) {
                    $query = BusinessLoanFacilityDetails::with('customer', 'route.fdo', 'created_by')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('route_code'), function ($query) use ($request) {
                            $query->where('route_id', $request->route_code);
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.FacilityReport.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getRoutes($id)
    {
        $routes = BusinessLoanRoute::where('branch', $id)->get();
        return $routes;
    }


    public function bl_guarantor_details_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        }
                    }
                    $query = BusinessLoanFacilityHasGuarantor::with('relationship', 'branch', 'customer', 'province', 'district', 'city', 'occupation', 'created_by')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })

                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('gurantor', function ($data) {
                        $gurantor = ucwords(str_replace('_', ' ', $data->gurantor));
                        return $gurantor;
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['image', 'action', 'gurantor'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Guarantor.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_facility_charges_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        }
                    }
                    $query = BusinessLoanFacilityCharge::with('facility.customer', 'created_by')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('created_at', function ($query) {
                        return $query->created_at->format('Y-m-d');
                    })
                    ->addColumn('status', function ($data) {
                        $badge = '';

                        switch ($data->status) {
                            case 'paid':
                                $badge = '<span class="badge bg-success">Paid</span>';
                                break;

                            case 'pending':
                                $badge = '<span class="badge bg-warning text-dark">Pending</span>';
                                break;

                            case 'cancled':
                                $badge = '<span class="badge bg-danger">Cancled</span>';
                                break;

                            case 'pending-cancel':
                                $badge = '<span class="badge bg-dark">Pending Cancel</span>';
                                break;

                            default:
                                $badge = '<span class="badge bg-secondary" style="text-transform: capitalize;">' . $data->status . '</span>';
                                break;
                        }


                        return $badge;
                    })

                    ->rawColumns(['status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Facility_charges.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_installment_report(Request $request)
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
                    }
                }
                if ($request->branch_id) {
                    $query = BusinessLoanPayment::with('facility.customer', 'created_by')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->from);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('status', function ($query) {
                        switch ($query->status) {
                            case 'confirm':
                                return '<span class="badge bg-success">Approved</span>';
                            case 'pending':
                                return '<span class="badge bg-warning">Pending</span>';
                            case 'pending_cancel':
                                return '<span class="badge bg-danger">Pending Rejection</span>';
                            case 'canceled':
                                return '<span class="badge bg-danger">Canceled</span>';
                            default:
                                return '<span class="badge bg-warning" style="text-transform: capitalize;">' . $query->status . '</span>';
                        }
                    })
                    ->rawColumns(['date_time', 'status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Installment.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_areas_details(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $query = BusinessLoanFacilityDetails::with('customer', 'created_by', 'approvals')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->where('arrears_amount', '>', '0')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->from);
                        })
                        ->when($request->filled('to'), function ($query) use ($request) {
                            $query->whereDate('created_at', '<=', $request->to);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addColumn('facility_status', function ($query) {
                        return $query->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning">Matured</span>';
                    })

                    ->rawColumns(['facility_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Areas_Details.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    public function bl_portfolio_details(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $query = BusinessLoanFacilityDetails::with('customer', 'created_by', 'approvals')
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->from);
                        })
                        ->when($request->filled('to'), function ($query) use ($request) {
                            $query->whereDate('created_at', '<=', $request->to);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addColumn('facility_status', function ($query) {
                        return $query->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning">Matured</span>';
                    })

                    ->rawColumns(['facility_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Portfolio_Details.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function get_facility_codes(Request $request)
    {
        try {
            $data = BusinessLoanFacilityDetails::with('customer')
                ->when($request->filled('customer_code'), function ($query) use ($request) {
                    $query->whereHas('customer', function ($query) use ($request) {
                        $query->where('code', $request->customer_code);
                    });
                })
                ->when($request->filled('nic'), function ($query) use ($request) {
                    $query->whereHas('customer', function ($query) use ($request) {
                        $query->where('nic', $request->nic);
                    });
                })
                ->pluck('facility_code')->toArray();
            return $data;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function installment_schedule($id)
    {
        try {
            $query = BusinessLoanFacilityDetails::find($id);
            return $this->business_loan_schedule($query);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }


    public function recovery_breakup_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        } else {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[0])->endOfDay();
                        }
                    }
                    $query = BusinessLoanPaymentTransactionSummery::with('facility.customer', 'facility.customer.branch', 'facility.route', 'receipt', 'facility.products')
                        ->where('receipt_no', '!=', null)
                        ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        // ->when($request->route != 'all', function ($query) use ($request) {
                        //     $query->whereHas('facility.route', function ($query) use ($request) {
                        //         $query->where('route_id', $request->route);
                        //     });
                        // })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('date', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->rawColumns([])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Recovery_Breakup.index', ['branchs' => $branchs]);
            // return view('businessloan::Reports.Installment.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function due_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        } else {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[0])->endOfDay();
                        }
                    }
                    $query = BusinessLoanPaymentTransactionSummery::with('facility.customer', 'facility.customer.branch', 'facility.route', 'receipt', 'facility.products')
                        ->where('payment_type', '!=', null)
                        ->where('payment_type', 'debit')
                        ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when($request->route != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.route', function ($query) use ($request) {
                                $query->where('route_id', $request->route);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.route', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            // $query->whereHas('facility', function ($query) use ($startDate, $endDate) {
                            //     $query->whereBetween('date', [$startDate, $endDate]);
                            // });
                            $query->whereBetween('date', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->facility->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->editColumn('date', function ($query) {
                        $date = Carbon::parse($query->date)->format('d-m-Y');

                        return $date;
                    })
                    ->addColumn('compulsory', function ($query) {
                        $product_savings = $query->facility->products?->savings[0] ?? null;

                        return $product_savings ? $product_savings->amount : null;
                    })
                    ->rawColumns(['compulsory'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Due_Report.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            // dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cbsl_report(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');
            set_time_limit(500);
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        } else {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[0])->endOfDay();
                        }
                    }
                    $query = BusinessLoanFacilityDetails::with(
                        'customer',
                        'customer.gsd',
                        'customer.city',
                        'customer.district',
                        'customer.branch',
                        'route',
                        'products',
                        'payment_transaction_summaries',
                        'customer.business_loan_credit_evaluation.sector',
                        'customer.business_loan_credit_evaluation.sector.category',
                        'customer.business_loan_credit_evaluation.sector.sub_sector'
                    )
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when($request->route != 'all', function ($query) use ($request) {
                            $query->where('route_id', $request->route);
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('route', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('grunting_date', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                // dd($query->first()->route);
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })->addColumn('future_interest', function ($query) {
                        return $this->calculateFutureInterest($query);
                    })
                    ->addColumn('future_capital', function ($query) {
                        return $this->calculateFutureCapital($query);
                    })
                    ->addColumn('capital_arrears', function ($query) {
                        return $this->capitalArrears($query);
                    })
                    ->addColumn('actual_capital', function ($query) {
                        return ($this->calculateFutureCapital($query) + $this->capitalArrears($query));
                    })
                    ->addColumn('actual_interest', function ($query) {
                        return ($this->calculateFutureInterest($query) + $this->interestArrears($query));
                    })
                    ->addColumn('interest_arrears', function ($query) {
                        return $this->interestArrears($query);
                    })
                    ->addColumn('paid_capital', function ($query) {
                        return $query->facility_amount ?  $query->facility_amount - ($this->calculateFutureCapital($query) + $this->capitalArrears($query)) : 0;
                    })
                    ->addColumn('paid_interest', function ($query) {
                        $interest = $query->agreed_amount - $query->facility_amount;
                        return $interest ?  $interest - ($this->calculateFutureInterest($query) + $this->interestArrears($query)) : 0;
                    })
                    ->addColumn('paid_od', function ($query) {
                        if ($query->facility_status !== 'settled') {
                            $sum_of_default = $query->payment_transaction_summaries->where('facility_code', $query->facility_code)->where('payment_type', 'debit')
                                ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                                ->sum('default_amount');
                            return $sum_of_default;
                        }
                        return 0;
                    })
                    ->addColumn('outstanding', function ($query) {
                        return $this->calculateGrossOutstanding($query);
                    })
                    // ->editColumn('center', function ($query) {
                    //     return $query->customer->last_group_loan_family_detail->center->center_name;
                    // })
                    ->addColumn('total_paid_amount', function ($query) {
                        $sum_of_credit = $query->payment_transaction_summaries->where('facility_code', $query->facility_code)->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            ->sum('credit');
                        return $sum_of_credit ? $sum_of_credit : 0;
                    })
                    ->addColumn('last_paid', function ($query) {
                        $last_payment = $query->payment_transaction_summaries()
                            ->where('facility_code', $query->facility_code)
                            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            ->latest('id')
                            ->first();
                        return [
                            'amount' => $last_payment ? $last_payment->credit : '0',
                            'date' => $last_payment ? carbon::parse($last_payment->date)->format('Y-m-d') : '-',
                        ];
                    })
                    ->addColumn('irr', function ($query) {
                        $irr = $this->business_loan_schedule($query);
                        return $irr[0]['irr'] ?? '0';
                    })
                    ->addColumn('portfolio_capital', function ($query) {
                        return $this->calculatePortfolioCapital($query);
                    })
                    ->addColumn('portfolio_interest', function ($query) {
                        return $this->calculatePortfolioInterest($query);
                    })
                    ->addColumn('ndia', function ($query) {
                        $arrearsStartDate = $this->calculateArrearsStart($query);
                        return $arrearsStartDate ? $arrearsStartDate : '0';
                    })
                    ->rawColumns(['paid_od', 'fdo', 'paid_capital', 'paid_interest', 'capital_arrears', 'interest_arrears', 'future_interest', 'future_capital', 'capital_arrears', 'irr', 'ndia', 'actual_capital', 'actual_interest', 'portfolio_capital'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cbslExportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');
            ini_set('max_execution_time', 1000);
            $export = new BusinessLoanCBSLExport(
                $request->all()
            );

            $fileName = 'cbsl' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Excel::store($export, $filePath, 'public');

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function report()
    {
        $branchs = Branch::all();
        return view('businessloan::Reports.CBSL_Report.index', ['branchs' => $branchs]);
    }

    public function bl_penalty_income_collection(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        } else {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[0])->endOfDay();
                        }
                    }
                    $query = BusinessLoanPaymentTransactionSummery::with('facility.customer', 'facility.customer.branch', 'receipt', 'facility.products')

                        ->whereNotIn('payment_type', ['debit'])
                        ->where('default_amount', '>', '0')
                        ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('date', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->rawColumns([''])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Penalty.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_par_report()
    {
        try {
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Reports.Par.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function business_loan_par_genarate(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 1000);
        try {
            if ($request->branch_id) {
                if ($request->date) {
                    $reportDate = $request->input('date_from', $request->date);
                } else {
                    $reportDate = $request->input('date_from', now());
                }
                // Initialize totals
                $totalPP = $totalP1 = $totalP30 = $totalP60 = $totalP90 = $totalP120 = $totalP150 = $totalP180 = $totalP365 = 0;
                $loans = BusinessLoanFacilityDetails::with('customer.family_details.center', 'payments')
                    ->whereIn('facility_status', ['activated', 'matured'])
                    ->whereHas('payments', function ($query) use ($reportDate) {
                        $query->where('status', 'confirm')
                            ->whereDate('created_at', '<=', $reportDate);
                    })
                    ->when(
                        $request->branch_id != 'all',
                        function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        }
                    )
                    ->when($request->fdo_id != 'all', function ($query) use ($request) {
                        $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                            $query->where('fdo_id', $request->fdo_id);
                        });
                    })
                    ->when($request->filled('facility_code'), function ($query) use ($request) {
                        $query->where('facility_code', $request->facility_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->get();
                // Data structure for PAR report
                $reportData = [];

                $total_facility_amount = 0;
                foreach ($loans as $loan) {
                    $loanPortFolio = $this->checkDueCollection($loan->id, $reportDate, $loan);
                    $arrearsAmount = $loan->arrears_amount;
                    // Initialize row for the current loan
                    $centers = $loan->customer->family_details->where('status', 'active')->first();
                    // $center = GroupLoanCenter::find($centers->center_id);
                    // $fdo = User::find($center->fdo_id);
                    $row = [
                        'facility_code' => $loan->facility_code,
                        'branch' => $loan->customer->branch->name,
                        // 'center' => $center->center_name,
                        'fdo' => "",
                        'cus_nic' => $loan->customer->nic,
                        'initial_name' => $loan->customer->name_with_initial,
                        'facility_amount' => number_format($loan->facility_amount, 2, '.', ','),
                        'NDIA' => $this->calculateArrearsStart($loan) ?? 0,
                        'par_amount' => number_format($loanPortFolio, 2, '.', ','),
                        'par_1' => 0,
                        'par_30' => 0,
                        'par_60' => 0,
                        'par_90' => 0,
                        'par_120' => 0,
                        'par_150' => 0,
                        'par_180' => 0,
                        'par_365' => 0,
                    ];
                    $total_facility_amount += $loan->facility_amount;
                    // if ($arrearsAmount != '0.00') {
                    // Add PAR amount to the correct period (1-30, 31-60, etc.)
                    if ($this->checkDateRange($loan->id, $reportDate, 0, 30)) {
                        $row['par_1'] = $loanPortFolio;
                        $totalP1 += $loanPortFolio;
                    }
                    // Repeat similar logic for other date ranges: 31-60, 61-90, etc.
                    if ($this->checkDateRange($loan->id, $reportDate, 31, 60)) {
                        $row['par_30'] = $loanPortFolio;
                        $totalP30 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 61, 90)) {
                        $row['par_60'] = $loanPortFolio;
                        $totalP60 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 91, 120)) {
                        $row['par_90'] = $loanPortFolio;
                        $totalP90 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 121, 150)) {
                        $row['par_120'] = $loanPortFolio;
                        $totalP120 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 151, 180)) {
                        $row['par_150'] = $loanPortFolio;
                        $totalP150 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 181, 365)) {
                        $row['par_180'] = $loanPortFolio;
                        $totalP180 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 366, 1000)) {
                        $row['par_365'] = $loanPortFolio;
                        $totalP365 += $loanPortFolio;
                    }
                    // }
                    // Add the row to the report data
                    $reportData[] = $row;
                    // Add to total
                    $totalPP += $loanPortFolio;
                }
                $par1Percent = $total_facility_amount > 0 ? ($totalP1 / $total_facility_amount) * 100 : 0;
                $par30Percent = $total_facility_amount > 0 ? ($totalP30 / $total_facility_amount) * 100 : 0;
                $par60Percent = $total_facility_amount > 0 ? ($totalP60 / $total_facility_amount) * 100 : 0;
                $par90Percent = $total_facility_amount > 0 ? ($totalP90 / $total_facility_amount) * 100 : 0;
                $par120Percent = $total_facility_amount > 0 ? ($totalP120 / $total_facility_amount) * 100 : 0;
                $par150Percent = $total_facility_amount > 0 ? ($totalP150 / $total_facility_amount) * 100 : 0;
                $par185Percent = $total_facility_amount > 0 ? ($totalP180 / $total_facility_amount) * 100 : 0;
                $par365Percent = $total_facility_amount > 0 ? ($totalP365 / $total_facility_amount) * 100 : 0;

                // Final row for totals
                $reportData[] = [
                    'facility_code' => 'TOTAL',
                    'branch' => "",
                    'cus_nic' => "",
                    'fdo' => "",
                    'initial_name' => "",
                    'facility_amount' => number_format($total_facility_amount, 2),
                    'NDIA' => "",
                    'par_amount' => number_format($totalPP, 2),
                    'par_1' => number_format($totalP1, 2),
                    'par_30' => number_format($totalP30, 2),
                    'par_60' => number_format($totalP60, 2),
                    'par_90' => number_format($totalP90, 2),
                    'par_120' => number_format($totalP120, 2),
                    'par_150' => number_format($totalP150, 2),
                    'par_180' => number_format($totalP180, 2, '.', ''),
                    'par_365' => number_format($totalP365, 2),
                ];
                $reportData[] = [
                    'facility_code' => 'PAR Percentages (%)',
                    'branch' => "",
                    'cus_nic' => "",
                    'fdo' => "",
                    'initial_name' => "",
                    'facility_amount' => "",
                    'NDIA' => "",
                    'par_amount' => "",
                    'par_1' => number_format($par1Percent, 2),
                    'par_30' => number_format($par30Percent, 2),
                    'par_60' => number_format($par60Percent, 2),
                    'par_90' => number_format($par90Percent, 2),
                    'par_120' => number_format($par120Percent, 2),
                    'par_150' => number_format($par150Percent, 2),
                    'par_180' => number_format($par185Percent, 2),
                    'par_365' => number_format($par365Percent, 2),
                ];
                return response()->json(['data' => $reportData, 'status' => true], 200);
            }
            return response()->json(['data' => [], 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    private function checkDateRange($facility_id, $reportDate, $from, $to)
    {
        try {
            $facility = BusinessLoanFacilityDetails::find($facility_id);
            $daysDiff = $this->calculateArrearsStart($facility);
            if ($daysDiff) {
                return ($daysDiff >= $from && $daysDiff < $to);
            }
            return false;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    private function checkDueCollection($facility_id, $reportDate, $loan)
    {
        try {
            // dd($facility_id, $reportDate, $loan);
            $payments = BusinessLoanPayment::where('status', 'confirm')
                ->where('facility_id', $facility_id)
                ->whereDate('created_at', '<=', $reportDate)
                ->sum('paid_amount');
            if ($payments) {
                return $loan->agreed_amount - $payments;  // Replace this with actual logic
            }
            return $loan->current_balance;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function business_loan_par_export(Request $request)
    {
        try {
            $reportData = [];
            if ($request->branch_id) {
                if ($request->date) {
                    $reportDate = $request->input('date_from', $request->date);
                } else {
                    $reportDate = $request->input('date_from', now());
                }
                // Initialize totals
                $totalPP = $totalP1 = $totalP30 = $totalP60 = $totalP90 = $totalP120 = $totalP150 = $totalP180 = $totalP365 = 0;
                $loans = BusinessLoanFacilityDetails::with('customer.family_details.center', 'payments')
                    ->whereIn('facility_status', ['activated', 'matured'])
                    ->whereHas('payments', function ($query) use ($reportDate) {
                        $query->where('status', 'confirm')
                            ->whereDate('created_at', '<=', $reportDate);
                    })
                    ->when(
                        $request->branch_id != 'all',
                        function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        }
                    )
                    ->when($request->fdo_id != 'all', function ($query) use ($request) {
                        $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                            $query->where('fdo_id', $request->fdo_id);
                        });
                    })
                    ->when($request->filled('facility_code'), function ($query) use ($request) {
                        $query->where('facility_code', $request->facility_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->get();
                // Data structure for PAR report
                $reportData = [];

                $total_facility_amount = 0;
                foreach ($loans as $loan) {
                    $loanPortFolio = $this->checkDueCollection($loan->id, $reportDate, $loan);
                    $arrearsAmount = $loan->arrears_amount;
                    // Initialize row for the current loan
                    $centers = $loan->customer->family_details->where('status', 'active')->first();
                    // $center = GroupLoanCenter::find($centers->center_id);
                    // $fdo = User::find($center->fdo_id);
                    $row = [
                        'facility_code' => $loan->facility_code,
                        'branch' => $loan->customer->branch->name,
                        // 'center' => $center->center_name,
                        'fdo' => "",
                        'cus_nic' => $loan->customer->nic,
                        'initial_name' => $loan->customer->name_with_initial,
                        'facility_amount' => number_format($loan->facility_amount, 2, '.', ','),
                        'NDIA' => $this->calculateArrearsStart($loan) ?? 0,
                        'par_amount' => number_format($loanPortFolio, 2, '.', ','),
                        'par_1' => 0,
                        'par_30' => 0,
                        'par_60' => 0,
                        'par_90' => 0,
                        'par_120' => 0,
                        'par_150' => 0,
                        'par_180' => 0,
                        'par_365' => 0,
                    ];
                    $total_facility_amount += $loan->facility_amount;
                    // if ($arrearsAmount != '0.00') {
                    // Add PAR amount to the correct period (1-30, 31-60, etc.)
                    if ($this->checkDateRange($loan->id, $reportDate, 0, 30)) {
                        $row['par_1'] = $loanPortFolio;
                        $totalP1 += $loanPortFolio;
                    }
                    // Repeat similar logic for other date ranges: 31-60, 61-90, etc.
                    if ($this->checkDateRange($loan->id, $reportDate, 31, 60)) {
                        $row['par_30'] = $loanPortFolio;
                        $totalP30 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 61, 90)) {
                        $row['par_60'] = $loanPortFolio;
                        $totalP60 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 91, 120)) {
                        $row['par_90'] = $loanPortFolio;
                        $totalP90 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 121, 150)) {
                        $row['par_120'] = $loanPortFolio;
                        $totalP120 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 151, 180)) {
                        $row['par_150'] = $loanPortFolio;
                        $totalP150 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 181, 365)) {
                        $row['par_180'] = $loanPortFolio;
                        $totalP180 += $loanPortFolio;
                    }
                    if ($this->checkDateRange($loan->id, $reportDate, 366, 1000)) {
                        $row['par_365'] = $loanPortFolio;
                        $totalP365 += $loanPortFolio;
                    }
                    // }
                    // Add the row to the report data
                    $reportData[] = $row;
                    // Add to total
                    $totalPP += $loanPortFolio;
                }
                $par1Percent = $total_facility_amount > 0 ? ($totalP1 / $total_facility_amount) * 100 : 0;
                $par30Percent = $total_facility_amount > 0 ? ($totalP30 / $total_facility_amount) * 100 : 0;
                $par60Percent = $total_facility_amount > 0 ? ($totalP60 / $total_facility_amount) * 100 : 0;
                $par90Percent = $total_facility_amount > 0 ? ($totalP90 / $total_facility_amount) * 100 : 0;
                $par120Percent = $total_facility_amount > 0 ? ($totalP120 / $total_facility_amount) * 100 : 0;
                $par150Percent = $total_facility_amount > 0 ? ($totalP150 / $total_facility_amount) * 100 : 0;
                $par185Percent = $total_facility_amount > 0 ? ($totalP180 / $total_facility_amount) * 100 : 0;
                $par365Percent = $total_facility_amount > 0 ? ($totalP365 / $total_facility_amount) * 100 : 0;

                // Final row for totals
                $reportData[] = [
                    'facility_code' => 'TOTAL',
                    'branch' => "",
                    'cus_nic' => "",
                    'fdo' => "",
                    'initial_name' => "",
                    'facility_amount' => number_format($total_facility_amount, 2),
                    'NDIA' => "",
                    'par_amount' => number_format($totalPP, 2),
                    'par_1' => number_format($totalP1, 2),
                    'par_30' => number_format($totalP30, 2),
                    'par_60' => number_format($totalP60, 2),
                    'par_90' => number_format($totalP90, 2),
                    'par_120' => number_format($totalP120, 2),
                    'par_150' => number_format($totalP150, 2),
                    'par_180' => number_format($totalP180, 2, '.', ''),
                    'par_365' => number_format($totalP365, 2),
                ];
                $reportData[] = [
                    'facility_code' => 'PAR Percentages (%)',
                    'branch' => "",
                    'cus_nic' => "",
                    'fdo' => "",
                    'initial_name' => "",
                    'facility_amount' => "",
                    'NDIA' => "",
                    'par_amount' => "",
                    'par_1' => number_format($par1Percent, 2),
                    'par_30' => number_format($par30Percent, 2),
                    'par_60' => number_format($par60Percent, 2),
                    'par_90' => number_format($par90Percent, 2),
                    'par_120' => number_format($par120Percent, 2),
                    'par_150' => number_format($par150Percent, 2),
                    'par_180' => number_format($par185Percent, 2),
                    'par_365' => number_format($par365Percent, 2),
                ];
                return Excel::download(new BusinessLoanParReportExport($reportData), 'business_loan_par_report.xlsx');
            } else {
                return Excel::download(new BusinessLoanParReportExport($reportData), 'business_loan_par_report.xlsx');
            }
            return response()->json(['data' => [], 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_facility_fdo(Request $request)
    {
        try {
            if ($request->branch_id == 'all') {
                $fdos = BusinessLoanRoute::with('fdo')->get()
                    ->pluck('fdo')
                    ->unique('id');
            } else {
                $fdos = BusinessLoanRoute::with('fdo')
                    ->where('branch', $request->branch_id)
                    ->get()
                    ->pluck('fdo')
                    ->unique('id');
            }
            return $fdos;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function dueReportExportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');
            ini_set('max_execution_time', 1000);
            $export = new BusinessLoanDueExport(
                $request->all(),
                BusinessLoanPaymentTransactionSummery::class
            );

            $fileName = 'Due-Report' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Excel::store($export, $filePath, 'public');

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function calculateArrearsStart($facility)
    {
        if ($facility) {
            if ($facility->facility_status !== 'settled') {
                $lastPayments = $facility->payment_transaction_summaries()
                    ->whereIn('transaction_category', [
                        'weekly_installment',
                        'by_weekly_installment',
                        'monthly_installment',
                        'daily_installment'
                    ])->where('installment_status', 'pending')
                    ->orderBy('date', 'asc')
                    ->first();
                if ($lastPayments) {
                    $daysDifference = Carbon::parse($lastPayments->date)->diffInDays(Carbon::now());
                    return $daysDifference;
                } else {
                    return  $daysDifference = Carbon::parse($facility->grunting_date)->diffInDays(Carbon::now());
                }
            }
        }
        return 0;
    }
}

<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Traits\ArrearsCalculations;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use App\Exports\FacilityChargesExport;
use Modules\Customer\app\Models\Customer;
use App\Exports\GroupLoan\GroupLoanDueExport;
use App\Exports\GroupLoan\GroupLoanCBSLExport;
use Modules\Admin\app\Models\CompulsorySaving;
use Modules\GroupLoan\Exports\ParReportExport;
use App\Http\Resources\FacilityChargesResource;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Traits\GetLoanSchedule;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use App\Exports\GroupLoan\GroupLoanFacilitiesExport;
use App\Exports\GroupLoan\GroupLoanInstallmentExport;
use Faker\Provider\ar_EG\Payment;
use Modules\Admin\app\Models\FacilityRecoveryTransaction;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Resources\GroupLoanCBSLResource;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Models\SavingAccount;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Resources\GroupLoanDueExportResource;
use Modules\GroupLoan\app\Resources\GroupLoanInstallmentResource;

class InstallmentReportController extends Controller
{
    use GetLoanSchedule, ArrearsCalculations;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-report-loan_detail-view', ['only' => ['facility_charges_report']]);
        $this->middleware('permission:micro_loan-report-ledger_card-view', ['only' => ['ladger_card']]);
        $this->middleware('permission:micro_loan-report-installment_report-view', ['only' => ['installment_report']]);
        $this->middleware('permission:micro_loan-report-area_detail-view', ['only' => ['areas_details']]);
        $this->middleware('permission:micro_loan-report-portfolio_detail-view', ['only' => ['portfolio_details']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function installment_report(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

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

                if ($request->branch_id) {
                    $query = GroupLoanPayment::with('facility.customer', 'facility.customer.branch', 'created_by')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details', function ($query) use ($request) {
                                $query->whereHas('center', function ($query) use ($request) {
                                    $query->where('fdo_id', $request->fdo);
                                });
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
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('center', function ($data) {
                        $facility_code_id = GroupLoanLoanCode::where('facility_code', $data->facility->facility_code)->pluck('id')->first();
                        $family = $data->facility->customer->family_details()->where('facility_code_id', $facility_code_id)->first();
                        return $family->center->center_name;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->facility->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->rawColumns(['center', 'fdo'])
                    ->make(true);
            }
            $branchs = Branch::all();
            return view('grouploan::Reports.Installment.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function ladger_card(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->facility_code) {
                    $query = PaymentTransactionSummery::with('facility.customer', 'created_by', 'receipt')
                        ->orderBy('id', 'asc')
                        // ->branchFilter($request->branch_id)
                        // ->where('status', 'confirm')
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
                    ->addColumn('created_at', function ($query) {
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
            return view('grouploan::Reports.Ladger_card.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function areas_details(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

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
                if ($request->branch_id) {
                    $query = GroupLoanFacilityDetail::with('customer', 'created_by', 'approvals')
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->where('arrears_amount', '>', '0')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details', function ($query) use ($request) {
                                $query->whereHas('center', function ($query) use ($request) {
                                    $query->where('fdo_id', $request->fdo);
                                });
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
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('grunting_date', [$startDate, $endDate]);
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
            $branchs = Branch::all();
            return view('grouploan::Reports.Areas_Details.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function portfolio_details(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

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
                if ($request->branch_id) {
                    $query = GroupLoanFacilityDetail::with('customer', 'created_by', 'approvals')
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details', function ($query) use ($request) {
                                $query->whereHas('center', function ($query) use ($request) {
                                    $query->where('fdo_id', $request->fdo);
                                });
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
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('grunting_date', [$startDate, $endDate]);
                        });
                    // dd($startDate, $endDate);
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
            return view('grouploan::Reports.Portfolio_Details.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function facility_charges_report(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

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

                if ($request->branch_id) {
                    $data = GroupLoanCharges::with('facility.customer')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details', function ($query) use ($request) {
                                $query->whereHas('center', function ($query) use ($request) {
                                    $query->where('fdo_id', $request->fdo);
                                });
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
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $data = [];
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->status . '</span>';
                    })
                    ->rawColumns(['status'])
                    ->make(true);
            }
            $branchs = Branch::all();
            return view('grouploan::Reports.Facility_charges.index', compact('branchs'));
        } catch (\Throwable $th) {
        }
    }

    public function get_facility_codes(Request $request)
    {
        try {
            $data = GroupLoanFacilityDetail::with('customer')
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
            $query = GroupLoanFacilityDetail::with('customer', 'created_by')->find($id);
            return $this->calculateLoan($query);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function exportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

            $export = new FacilityChargesExport(
                $request->all(),
                GroupLoanCharges::class,
                FacilityChargesResource::class
            );

            $fileName = 'charges' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Excel::store($export, $filePath, 'public');

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function recovery_breakup_report(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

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
                    $query = PaymentTransactionSummery::with('facility.customer', 'facility.customer.branch', 'facility.customer.family_details.center', 'receipt', 'facility.products')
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
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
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
                    ->addColumn('created_at', function ($query) {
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
            return view('grouploan::Reports.Recovery_Breakup.index', ['branchs' => $branchs]);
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
                    $query = PaymentTransactionSummery::with('facility.customer', 'facility.customer.branch', 'facility.customer.last_family_detail_micro.center', 'facility.customer.family_details.center.has_fdo', 'receipt', 'facility.products')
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
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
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
                        $product_savings = $query->facility->products->latest_saving;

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
            return view('grouploan::Reports.Due_Report.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function dueReportExportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');
            ini_set('max_execution_time', 1000);
            $export = new GroupLoanDueExport(
                $request->all(),
                PaymentTransactionSummery::class,
                GroupLoanDueExportResource::class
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
                    $query = GroupLoanFacilityDetail::with(
                        'customer',
                        'customer.gsd',
                        'customer.city',
                        'customer.district',
                        'customer.branch',
                        'customer.family_details.center',
                        'customer.family_details.center.has_fdo',
                        'products',
                        'payment_transaction_summaries',
                        'customer.group_loan_credit_evaluation.sector',
                        'customer.group_loan_credit_evaluation.sector.category',
                        'customer.group_loan_credit_evaluation.sector.sub_sector'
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
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center.has_fdo', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('grunting_date', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('future_interest', function ($query) {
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
                    ->editColumn('center', function ($query) {
                        return $query->customer->last_group_loan_family_detail->center->center_name;
                    })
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
                        $irr = $this->calculateLoan($query);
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

    public function report()
    {
        $branchs = Branch::all();
        return view('grouploan::Reports.CBSL_Report.index', ['branchs' => $branchs]);
    }

    public function cus_details(Request $request)
    {
        try {
            $cus_data = GroupLoanFacilityDetail::with('customer')->where('facility_code', $request->facility_code)->first();
            $saving_data = CompulsorySaving::where('customer_id', $cus_data->customer_id)->latest('id')->first();
            $get_pending_request_blance = FacilityRecoveryTransaction::where('customer_id', $cus_data->customer_id)
                ->where('status', 'pending')
                ->sum('amount_recovered');
            $saving_data = $saving_data->balance - $get_pending_request_blance;
            if ($saving_data < 0) {
                $saving_data = 0;
            }
            return response()->json(['customer_name' => $cus_data->customer->name_with_initial, 'saving_balance' => $saving_data]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cus_details_by_nic(Request $request)
    {
        try {
            $cus_data = Customer::where('nic', $request->nic)->first();
            $saving_data = CompulsorySaving::where('customer_id', $cus_data->id)->latest('id')->first();
            if ($saving_data) {
                $get_pending_request_blance = FacilityRecoveryTransaction::where('customer_id', $cus_data->id)
                    ->where('status', 'pending')
                    ->sum('amount_recovered');
                $saving_balance = $saving_data->balance - $get_pending_request_blance;
                if ($saving_balance < 0) {
                    $saving_balance = 0;
                }
                return response()->json(['customer_name' => $cus_data->full_name, 'saving_balance' => $saving_balance]);
            } else {
                return response()->json(['message' => "Customer saving not found..!", 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
        }
    }

    public function penalty_income_collection(Request $request)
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
                    $query = PaymentTransactionSummery::with('facility.customer', 'facility.customer.branch', 'facility.customer.family_details.center', 'facility.customer.family_details.center.has_fdo', 'receipt', 'facility.products')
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
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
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
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->facility->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('compulsory', function ($query) {
                        $product_savings = $query->facility->products->savings[0];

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
            return view('grouploan::Reports.Penalty.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function group_loan_par()
    {
        try {
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.Par.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function group_loan_par_genarate(Request $request)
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
                $loans = GroupLoanFacilityDetail::with('customer.family_details.center', 'payments')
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
                    $center = GroupLoanCenter::find($centers->center_id);
                    $fdo = User::find($center->fdo_id);
                    $row = [
                        'facility_code' => $loan->facility_code,
                        'branch' => $loan->customer->branch->name,
                        'center' => $center->center_name,
                        'fdo' => $fdo->name,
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
                    'center' => "",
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
                    'center' => "",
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
            $facility = GroupLoanFacilityDetail::find($facility_id);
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
            // $payments = GroupLoanPayment::where('status', 'confirm')
            //     ->where('facility_id', $facility_id)
            //     ->whereDate('created_at', '<=', $reportDate)
            //     ->sum('paid_amount');
            // if ($payments) {
            //     // Assuming this function calculates outstanding balance based on the loan details
            //     return $loan->facility_amount - $payments;  // Replace this with actual logic
            // }

            // return $loan->facility_amount;
            return $this->calculatePortfolioCapital($loan);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function group_loan_par_export(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 1000);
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
                $loans = GroupLoanFacilityDetail::with('customer.family_details.center', 'payments')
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
                    $center = GroupLoanCenter::find($centers->center_id);
                    $fdo = User::find($center->fdo_id);
                    $row = [
                        'facility_code' => $loan->facility_code,
                        'branch' => $loan->customer->branch->name,
                        'center' => $center->center_name,
                        'fdo' => $fdo->name,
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
                    $this->checkDateRange($loan->id, $reportDate, 181, 365);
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
                    'center' => "",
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
                    'center' => "",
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
                return Excel::download(new ParReportExport($reportData), 'group_loan_par_report.xlsx');
            } else {
                return Excel::download(new ParReportExport($reportData), 'group_loan_par_report.xlsx');
            }
            return response()->json(['data' => [], 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function installmentExportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');
            // ini_set('max_execution_time', 1000);
            $export = new GroupLoanInstallmentExport(
                $request->all(),
                GroupLoanPayment::class,
                GroupLoanInstallmentResource::class
            );

            $fileName = 'installment' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Excel::store($export, $filePath, 'public');

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cbslExportCSV(Request $request)
    {

        try {
            ini_set('memory_limit', '4096M');
            ini_set('max_execution_time', 1000);
            $export = new GroupLoanCBSLExport(
                $request->all(),
                GroupLoanFacilityDetail::class,
                GroupLoanCBSLResource::class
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

    public function saving_accounts_report(Request $request)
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
                    $data = SavingAccount::with('created_by', 'approved_user', 'product', 'customer', 'branch')->latest();

                    $data->when($request->branch_id && $request->branch_id != 'all', function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('opening_date', [$startDate, $endDate]);
                        })
                        ->when($request->account_number, function ($query) use ($request) {
                            $query->where('account_number', $request->account_number);
                        })
                        ->when($request->nic, function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        });
                } else {
                    $data = [];
                }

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
                            case 'active':
                                $badge = 'bg-success';
                                break;
                            case 'inactive':
                                $badge = 'bg-danger';
                                break;
                            case 'rejected':
                                $badge = 'bg-danger';
                                break;
                            case 'closed':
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
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btnView" data-data=\'' . json_encode($data) . '\'><i title="View" class="ri ri-file-list-fill"></i></button> ';
                        $buttons .= ' <button class="btn btn-info btn-sm btnPrint" data-data=\'' . json_encode($data) . '\'><i title="View" class="ri ri-printer-fill"></i></button> ';

                        return $buttons;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }

            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }

            return view('grouploan::Reports.SavingAccount.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSavingAccount(Request $request)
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
                    $data = SavingAccountTransaction::with('account.customer')
                        ->when($request->branch_id && $request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('account', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('date', [$startDate, $endDate]);
                        })
                        ->when($request->account_number, function ($query) use ($request) {
                            $query->whereHas('account', function ($query) use ($request) {
                                $query->where('account_number', $request->account_number);
                            });
                        })
                        ->when($request->nic, function ($query) use ($request) {
                            $query->whereHas('account.customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->latest();
                } else {
                    $data = [];
                }
                if (!\auth()->user()->hasRole('super_admin')) {
                    $data->whereHas('account', function ($query) {
                        $query->where('branch_id', auth()->user()->branch_id);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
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
            return view('grouploan::Reports.SavingAccountTransactions.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function passbook_print_transaction(Request $request){
        try{


            // dd($request->all());
            if ($request->account_number) {
                $accountExists = SavingAccount::where('account_number', $request->account_number)->exists();

                if (!$accountExists) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Account number not found.'
                    ], 404);
                }
            }

            return response()->json(['message' => 'success', 'status' => true], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function passbook_print_transaction_statement(Request $request){
         try{


            // dd($request->all());
            if ($request->account_number) {
                $accountExists = SavingAccount::where('account_number', $request->account_number)->exists();

                if (!$accountExists) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Account number not found.'
                    ], 404);
                }
            }

            if($request->date_range == null){
                return response()->json([
                    'status' => false,
                    'message' => 'Date range is required.'
                ], 404);
            }

            return response()->json(['message' => 'success', 'status' => true], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

}

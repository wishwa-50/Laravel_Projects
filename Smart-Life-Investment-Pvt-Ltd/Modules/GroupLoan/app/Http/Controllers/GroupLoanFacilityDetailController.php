<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Traits\PdfUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\app\Models\BankBranch;
use Yajra\DataTables\Facades\DataTables;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\GroupLoan\app\Models\GroupMapping;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use App\Exports\GroupLoan\GroupLoanFacilitiesExport;
use Modules\Customer\app\Models\CustomerInquiry;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanCreditEvaluation;
use Modules\GroupLoan\app\Models\GroupLoanProductHasCharge;
use Modules\GroupLoan\app\Models\GroupLoanProductHasPeriod;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Models\GroupLoanFacilityHasCharge;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;
use Modules\GroupLoan\app\Models\GroupLoaFacilityHasBankDetails;
use Modules\GroupLoan\app\Traits\GroupLoanLoanInstallmentSchedule;
use Modules\GroupLoan\app\Http\Requests\GroupLoanFacilityDetailRequest;

class GroupLoanFacilityDetailController extends Controller
{
    use GroupLoanLoanInstallmentSchedule, AmortizationScheduleTrait, PdfUpload;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-application-facility-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-application-facility-view|micro_loan-application-facility-update', ['only' => ['index', 'show']]);
        //        $this->middleware('permission:micro_loan-application-facility-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:micro_loan-report-loan_detail-view', ['only' => ['facility_details_report']]);
        $this->middleware('permission:micro_loan-application-facility-view', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals', 'payments', 'facility_cancel');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals', 'payments', 'facility_cancel')->whereIn('customer_id', $branch_customer_ids);
                }
                $data = $data->when(
                    $request->facility_status != 'all',
                    function ($query) use ($request) {
                        $query->whereIn('facility_status', [$request->facility_status]);
                    }
                );
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        $statusColors = [
                            'pending' => 'bg-warning',
                            'canceled' => 'bg-danger',
                            'pending-cancel' => 'bg-warning',
                            'reject-cancel' => 'bg-dark',
                            'activated' => 'bg-success',
                            'matured' => 'bg-info',
                            'settled' => 'bg-secondary',
                            'write-of' => 'bg-danger',
                            'rejected' => 'bg-danger',
                        ];

                        $status = strtolower($data->facility_status);
                        $colorClass = $statusColors[$status] ?? 'bg-light text-dark';

                        return '<span class="badge ' . $colorClass . '" style="text-transform: capitalize;">' . ucfirst(str_replace('-', ' ', $status)) . '</span>';
                    })

                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-application-facility-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-sm m-1 btn-info btnView" id="btnView" data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        if (auth()->user()->can('micro_loan-approval-loan_cancellation-module')) {
                            if (empty($data->payments->count() > 0)) {
                                if (empty($data->facility_cancel->count() > 0)) {
                                    $buttons .= '<button class="btn btn-sm m-1 btn-danger btnCancel" id="btnCancel" ';
                                    $buttons .= 'data-id="' . $data->id . '" title="Cancel"><i class="ri-close-circle-line"></i></button>';
                                }
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $products = GroupLoanProduct::all();
            $periods = LoanPeriods::all();
            $cros = User::all();
            $charges = LoanChargesType::all();
            $banks = Bank::all();
            return view('grouploan::Facility.index', compact('periods', 'charges', 'cros', 'products', 'banks'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanFacilityDetailRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $bank_data = [];
            $bank_data['bank_id'] = $request->bank_id;
            $bank_data['branch_id'] = $request->branch_id;
            $bank_data['bank_account_no'] = $request->bank_account_no;
            $periods = LoanPeriods::find($request->period);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $data = $this->group_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
                $input['created_by'] = auth()->user()->id;
                $input['customer_id'] = $customer->id;
                $input['period'] = $periods->period;
                $input['period_id'] = $request->period;
                $input['capital_balance'] = $request->facility_amount;
                $input['interest_balance'] = $data['total_interest_amount'];
                $input['installment'] = $data['installment_value'];
                $input['current_balance'] = $data['total_interest_amount'] + $request->facility_amount;
                $input['agreed_amount'] = $data['total_interest_amount'] + $request->facility_amount;
                $input['ref_no'] = FinanceGlTransaction::maxReferenceNo() + 1;
                $input['attachment'] = $this->save_pdf($request->file('attachment'), 'facility_attachments', null);
                $facility = GroupLoanFacilityDetail::create($input);
                if ($facility) {
                    $charges = GroupLoanProductHasCharge::with('charge')->where('product_id', $facility->product_id)->get();
                    foreach ($charges as $charge) {
                        $facility_charges = GroupLoanFacilityHasCharge::create([
                            'facility_id' => $facility->id,
                            'charge_id' => $charge->charge_id,
                            'value' => $charge->value,
                            'value_type' => $charge->value_type,
                        ]);
                    }
                    if ($request->bank_id != null) {
                        $bank_data['facility_id'] = $facility->id;
                        $bankDetails = GroupLoaFacilityHasBankDetails::create($bank_data);
                    }
                    DB::commit();
                    if ($facility->facility_type === 'micro') {

                        return response()->json([
                            'message' => 'Facility Created Successfully !',
                            'next' => true,
                            'next_path' => route('group_loan.group_mapping.index'), //group_mapping
                            'next_process_name' => 'Group Mapping',
                            'next_param_name' => 'facility_code',
                            'next_param_value' => $facility->facility_code ?? '',
                            'status' => true
                        ], 200);
                    } else {
                        return response()->json([
                            'message' => 'Facility Created Successfully !',
                            'next' => true,
                            'next_path' => route('group_loan.individual.index'),
                            'next_process_name' => 'Guarantor Details',
                            'next_param_name' => 'facility_code',
                            'next_param_value' => $facility->facility_code ?? '',
                            'status' => true
                        ], 200);
                    }
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }
            DB::rollBack();
            return response()->json(['message' => 'server error', 'status' => false], 500);
        } catch (\Throwable $th) {
            DB::rollBack();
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
        $data['facility_details'] = GroupLoanFacilityDetail::with(
            'customer',
            'bank_details',
            'bank_details.bank',
            'bank_details.branch',
            'products'
        )
            ->findOrFail($id);
        $data['family_details'] = GroupLoanCustomerFamilyDetail::with('customer', 'relationship', 'center', 'occupation')
            ->where('customer_id', $data['facility_details']->customer_id)->latest('id')->first();
        $data['customer'] = Customer::with('branch', 'branch.province', 'branch.district', 'branch.city', 'title', 'gsd')->where('id', $data['facility_details']->customer_id)->first();
        $data['credit_evaluation'] = GroupLoanCreditEvaluation::with(
            'customer',
            'facility',
            'other_incomes',
            'credit_cards',
            'laon_details',
            'other_expenses',
            'sector'
        )
            ->where('customer_id', $data['facility_details']->customer_id)->first();

        $code = $data['facility_details']->facility_code;

        if (strpos($code, '/R') !== false) {
            $code = str_replace('/R', '', $code);
        }

        // $data['guarantors'] = GroupMapping::with('customer', 'guarantor1', 'guarantor2', 'guarantor3', 'guarantor4')
        //     ->where('facility_code', $data['facility_details']->facility_code)->first();

        $data['guarantors'] = GroupMapping::with('customer', 'guarantor1', 'guarantor2', 'guarantor3', 'guarantor4')
            ->where('facility_code', $code)->first();
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $bank_data = [];
            $bank_data['bank_id'] = $request->bank_id;
            $bank_data['branch_id'] = $request->branch_id;
            $bank_data['bank_account_no'] = $request->bank_account_no;
            $periods = LoanPeriods::find($request->period);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $facility = GroupLoanFacilityDetail::findOrFail($id);
                $data = $this->group_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
                $input['update_by'] = auth()->user()->id;
                $input['customer_id'] = $customer->id;
                $input['period'] = $periods->period;
                $input['period_id'] = $request->period;
                $input['capital_balance'] = $request->facility_amount;
                $input['interest_balance'] = $data['total_interest_amount'];
                $input['installment'] = $data['installment_value'];
                $input['current_balance'] = $data['total_interest_amount'] + $request->facility_amount;
                $input['agreed_amount'] = $data['total_interest_amount'] + $request->facility_amount;
                $facility->update($input);
                if ($facility) {
                    $charges = GroupLoanProductHasCharge::with('charge')->where('product_id', $facility->product_id)->get();

                    foreach ($charges as $charge) {
                        GroupLoanFacilityHasCharge::updateOrCreate(
                            [
                                'facility_id' => $facility->id,
                                'charge_id' => $charge->charge_id,
                            ],
                            [
                                'value' => $charge->value,
                                'value_type' => $charge->value_type,
                            ]
                        );
                    }

                    $bank_data['facility_id'] = $facility->id;
                    if ($bank_data['bank_account_no']) {
                        GroupLoaFacilityHasBankDetails::updateOrCreate(
                            ['facility_id' => $facility->id],
                            $bank_data
                        );
                    }
                    DB::commit();
                    return response()->json([
                        'message' => 'Facility Updated Successfully !',
                        'status' => true
                    ], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }
            DB::rollBack();
            return response()->json(['message' => 'server error', 'status' => false], 500);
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

    public function get_product_periods(Request $request)
    {
        try {

            $product_periods = GroupLoanProductHasPeriod::with('period_data')->where('product_id', $request->id)->get();
            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_product_periods_rate(Request $request)
    {
        try {
            $product_periods = GroupLoanProductHasPeriod::with('period_data')
                ->where('product_id', $request->product_id)
                ->where('period_id', $request->id)->first();

            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function loan_installment_schedule(Request $request)
    {
        try {
            $periods = LoanPeriods::find($request->product_period);
            $data = $this->group_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
            return response()->json(['data' => $data]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_customer_detail_for_facility(Request $request)
    {
        try {
            $customer = Customer::where('code', $request->code)->first();

            $inquery_data = CustomerInquiry::whereRaw('LOWER(nic) = ?', [strtolower($customer->nic)])
                ->where('status', 'approved')
                ->where('facility_ststus', false)
                ->where('inquiry_type', 'micro')
                ->latest('id')
                ->first();

            if ($customer == null) {
                return response()->json(['message' => 'Can\'t Find Customer With This Code', 'status' => false], 422);
            }
            if (!Auth::user()->hasRole('super_admin')) {
                if (auth()->user()->branch_id != $customer->branch_id) {
                    return response()->json(['message' => 'You Can\'t Create Facility For This Customer', 'status' => false], 422);
                }
            }
            $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();
            $facilityCodes = GroupLoanCustomerFamilyDetail::whereHas('customer', function ($query) use ($request) {
                $query->where('code', $request->code);
            })
                ->where('status', 'active')
                // ->whereIn('customer_id', $exist_mapped_customers)
                ->with('facility')
                ->get()
                ->value('facility.facility_code');
            $loan_code = GroupLoanLoanCode::where('facility_code', $facilityCodes)->first();
            $facility = GroupLoanFacilityDetail::where('facility_code', $facilityCodes)->first();
            $exist_record = GroupLoanFacilityDetail::where('facility_code', $facilityCodes)->exists();
            $check_evaluation = GroupLoanCreditEvaluation::where('customer_id', $customer->id)->where('facility_code_id', $loan_code->id)->first();

            if ($request->fac_edit == null) {
                if ($exist_record) {
                    return response()->json([
                        'message' => 'Customer already has a <strong>' . $facility->facility_status . '</strong>  Facility loan.' . '(' . $facilityCodes . ') and If Loan Has Settled Create New Family Details First',
                        'status' => $exist_record
                    ], 422);
                }
            }

            if ($check_evaluation) {
                $limit = 0;
                $count = GroupLoanFacilityDetail::where('customer_id', $customer->id)->count();
                $products = GroupLoanProduct::where('status', 'active')->oldest();
                if ($count > 0) {
                    $limit = $count;
                }
                if ($limit >= 1) {
                    $products = $products->get();
                } else {
                    $products = $products->where('cycle_no', '1')->get();
                }
                $bankDetails = GroupLoaFacilityHasBankDetails::where('customer_id', $customer->id)->where('facility_id')->first();


                return response()->json(['code' => $facilityCodes, 'data' => $products, 'inquery_data' => $inquery_data]);
            } else {
                return response()->json(['message' => 'Customer does not have credit evaluation. Do credit evaluation before adding facility details.' . '(' . $facilityCodes . ')', 'status' => $exist_record], 422);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_details_report(Request $request)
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
                    $query = GroupLoanFacilityDetail::with('customer', 'customer.branch', 'customer.family_details', 'customer.family_details.center', 'created_by', 'products')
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
                return \Yajra\DataTables\DataTables::of($query)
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
                    // ->addColumn('center', function ($data) {
                    //     $facility_code_id = GroupLoanLoanCode::where('facility_code', $data->facility_code)->pluck('id')->first();
                    //     $family = $data->customer->family_details()->where('facility_code_id', $facility_code_id)->first();
                    //     return $family->center->center_name;
                    // })
                    //following block check for the customer family details record with relavant facility id and sends center name as null if not found
                    ->addColumn('center', function ($data) {
                        $facility_code_id = GroupLoanLoanCode::where('facility_code', $data->facility_code)->value('id');

                        if ($facility_code_id) {
                            $family = $data->customer->family_details()->where('facility_code_id', $facility_code_id)->first();

                            if ($family) {
                                return $family->center?->center_name ?? '';
                            }
                        }
                        return '';
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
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
            return view('grouploan::Reports.FacilityReport.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function get_bank_branches($id)
    {
        try {
            return BankBranch::where('bank_id', $id)->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    // public function exportCSV(Request $request)
    // {
    //     try {
    //         ini_set('memory_limit', '4096M');

    //         $export = new GroupLoanFacilitiesExport($request->all());

    //         $fileName = 'group_loan_facilities' . uniqid() . '.csv';
    //         $filePath = 'exports/' . $fileName;

    //         Excel::store($export, $filePath, 'public');

    //         $url = asset('storage/' . $filePath);

    //         return response()->json(['url' => $url]);
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
    //     }
    // }

    public function exportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

            $export = new GroupLoanFacilitiesExport($request->all());

            $fileName = 'group_loan_facilities_' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Storage::disk('public')->makeDirectory('exports');

            $stored = Excel::store($export, $filePath, 'public');

            if (!$stored) {
                return response()->json(['message' => 'Failed to store the export file.', 'status' => false], 500);
            }

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_branch_wise_fdos($id)
    {
        $users = User::with('userDetails', 'userDetails.designation')
            ->whereHas('userDetails.designation', function ($query) {
                $query->whereIn('code', ['FDO', 'fdo']);
            })
            ->where('branch_id', $id)
            ->get();

        return $users;
    }

    public function find_exist_bank_acc(Request $request)
    {
        $customerBelongAcc = GroupLoaFacilityHasBankDetails::where('bank_account_no', $request->bank_account_no)
            ->pluck('customer_id')
            ->first();

        $getCustomer = Customer::where('code', $request->customer_code)->first();

        if (!empty($customerBelongAcc)) {
            if ($customerBelongAcc != $getCustomer->id) {
                return response()->json([
                    'message' => 'This bank account number cannot be used because it belongs to a ' . $getCustomer->name_with_initial . ' = (' . $getCustomer->code . ').',
                    'status' => false
                ], 422);
            }
        }

        return response()->json([
            'message' => 'Bank account number is valid for the provided customer.',
            'status' => true
        ]);
    }
}

<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use setasign\Fpdi\Fpdi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingReminderLetter;

class LeasingReminderLetterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-document-reminder_letter-view|leasing-document-reminder_letter-print', ['only' => ['index', 'show']]);

        $this->middleware('permission:micro_loan-operation-loan_inactive-view', ['only' => ['letter_inactive_view']]);
        $this->middleware('permission:micro_loan-operation-loan_inactive-inactive', ['only' => ['letter_inactive']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingFacilityDetail::with('customer')
                    // ->where('facility_code', $request->facility_code)
                    ->when($request->branch_id != 'all', function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id);
                        });
                    })
                    ->when($request->letter_type != 'all', function ($query) use ($request) {
                        $query->where('reminder_type', $request->letter_type === 'reminder_1' ? 'pending' : $request->letter_type);
                    })
                    ->when($request->filled('facility_code'), function ($query) use ($request) {
                        $query->where('facility_code', $request->facility_code);
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->customer_code);
                        });
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('next_letter_type', function ($data) {
                        $latestLetter = $data->reminder_letters()->latest()->first();

                        $letterType = '1 st Reminder';

                        if ($latestLetter) {
                            switch ($latestLetter->letter_type) {
                                case 'reminder_1':
                                    $letterType = '2 nd Reminder';
                                    break;
                                case 'reminder_2':
                                    $letterType = 'Notice To Terminate';
                                    break;
                                case 'reminder_3':
                                    $letterType = 'Termination';
                                    break;
                            }
                        }
                        return $letterType;
                    })
                    ->addColumn('last_issue_date', function ($data) {
                        $latestLetter = $data->reminder_letters()->latest()->first();
                        return $latestLetter ? $latestLetter->issue_date : '-';
                    })
                    ->addColumn('last_paid', function ($query) {
                        $last_payment = $query->payment_transaction_summaries()
                            ->where('facility_code', $query->facility_code)
                            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            ->latest()
                            ->first();
                        return [
                            'amount' => $last_payment ? $last_payment->credit : '0.0',
                            'date' => $last_payment ? Carbon::parse($last_payment->date)->format('Y-m-d') : '-',
                        ];
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-document-reminder_letter-print')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnApprove" id="btnLetterApprove" title="Print"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri  ri-printer-fill"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'next_letter_type', 'last_issue_date'])
                    ->make(true);
            }
            $facilities = LeasingFacilityDetail::with('customer')
                ->where('arrears_amount', '!=', 0)
                ->pluck('facility_code');
            $branches = Branch::all();
            return view('leasings::Reminder_Letters.index', ['branches' => $branches, 'facilities' => $facilities]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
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

    public function printReminder(Request $request, $id)
    {
        try {
            $data = LeasingFacilityDetail::with('customer', 'fdo')->where('id', $id)->first();
            $fileName = '';

            switch ($data->reminder_type) {
                case 'pending':
                    $fileName = '1_st_reminder';
                    break;
                case 'reminder_1':
                    $fileName = '2_nd_reminder';
                    break;
                case 'reminder_2':
                    $fileName = 'Notice_of_Termination';
                    break;
                case 'reminder_3':
                    $fileName = 'Termination_of_Lease';
                    break;
            }

            $outputFilePath = resource_path("PDF_Files/Leasings/{$fileName}_print.pdf");
            $originalFilePath = resource_path("PDF_Files/Leasings/{$fileName}.pdf");

            $this->fillReminder($originalFilePath, $outputFilePath, $data, $request);

            return response()->file($outputFilePath);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'error' => 'Failed to generate PDF',
            ], 500);
        }
    }

    public function fillReminder($file, $output_path, $data, $request)
    {
        try {
            DB::beginTransaction();

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $template = $fpdi->importPage(1);
            $size = $fpdi->getTemplateSize($template);
            $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
            $fpdi->useTemplate($template);
            switch ($data->reminder_type) {
                case 'pending':

                    $data->reminder_type = 'reminder_1';
                    $data->update();

                    $fpdi->SetFont("helvetica", "B", 11);
                    $fpdi->Text(25.9, 53, Carbon::now()->format('d-m-Y'));
                    $fpdi->SetXY(35, 58);
                    $fpdi->MultiCell(0, 5, wordwrap($data->customer->full_name . "\n"  . $data->customer->nic . "\n" . $data->customer->permanent_address, 59, "\n"), 0, 'L');
                    $fpdi->Text(120, 84.5, $data->facility_code);
                    $fpdi->Text(145, 90.0, number_format($data->arrears_amount, 2) . ' LKR');
                    $fpdi->Text(122, 96.0, number_format($data->default_arrears, 2) . ' LKR');
                    $fpdi->Text(122, 102.5, number_format($data->arrears_amount + $data->default_arrears, 2) . ' LKR');
                    $fpdi->Text(45, 118.1, Carbon::now()->format('d-m-Y'));
                    $fpdi->Text(147, 140.2, Carbon::now()->format('d-m-Y'));
                    break;
                case 'reminder_1':
                    $data->reminder_type = 'reminder_2';
                    $data->update();

                    $fpdi->SetFont("helvetica", "B", 11);
                    $fpdi->Text(25.9, 53, Carbon::now()->format('d-m-Y'));
                    $fpdi->SetXY(35, 58);
                    $fpdi->MultiCell(0, 4.5, wordwrap($data->customer->full_name . "\n"  . $data->customer->nic . "\n" . $data->customer->permanent_address, 59, "\n"), 0, 'L');
                    $fpdi->Text(120, 84.5, $data->facility_code);
                    $fpdi->Text(145, 90.0, number_format($data->arrears_amount, 2) . ' LKR');
                    $fpdi->Text(122, 96.0, number_format($data->default_arrears, 2) . ' LKR');
                    $fpdi->Text(122, 102.5, number_format($data->arrears_amount + $data->default_arrears, 2) . ' LKR');
                    $fpdi->Text(33, 128.1, number_format($data->arrears_amount + $data->default_arrears, 2));
                    $fpdi->SetFont("helvetica", "", 11);
                    $fpdi->Text(180, 153.2, number_format($data->arrears_amount + $data->default_arrears, 2));
                    break;
                case 'reminder_2':
                    $data->reminder_type = 'reminder_3';
                    $data->update();

                    $fpdi->SetFont("helvetica", "B", 10);
                    $fpdi->Text(45, 118.1, Carbon::now()->format('d-m-Y'));
                    $fpdi->Text(105, 80.5, $data->facility_code);
                    $fpdi->Text(105, 85.5, $data->customer->vehicle_detail->registered_no);
                    $fpdi->Text(105, 91, Carbon::now()->format('d-m-Y'));
                    break;
                case 'reminder_3':
                    $data->reminder_type = 'termination';
                    $data->update();

                    $fpdi->SetFont("helvetica", "B", 10);
                    // $fpdi->Text(45, 118.1, Carbon::now()->format('d-m-Y'));
                    $fpdi->Text(80, 80, $data->facility_code);
                    $fpdi->Text(80, 88, $data->customer->vehicle_detail->registered_no);
                    $fpdi->Text(80, 95.5, Carbon::now()->format('d-m-Y'));
                    break;
            }
            $last_payment = $data->payment_transaction_summaries()
                ->where('facility_code', $data->facility_code)
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                ->latest()
                ->first();
            $reminder = LeasingReminderLetter::create([
                'facility_id' => $data->id,
                'letter_type' => $data->reminder_type,
                'issued_by' => Auth::id(),
                'issue_date' => Carbon::now(),
                'ip' => $request->ip(),
                'last_pay_date' => $last_payment ? Carbon::parse($last_payment->date)->format('Y-m-d') : NULL,
                'status' => 'active',
            ]);
            DB::commit();
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }

    public function letter_inactive_view(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingReminderLetter::with('facility', 'facility.customer');
                    // ->where('status', 'active');
                $data->when($request->branch_id != 'all', function ($query) use ($request) {
                    $query->whereHas('facility.customer', function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    });
                });
                $data->when($request->letter_type != 'all', function ($query) use ($request) {
                    $query->where('letter_type',$request->letter_type);
                });
                $data->when($request->filled('facility_code'), function ($query) use ($request) {
                    $query->where('facility.facility_code', $request->facility_code);
                });
                $data->when($request->filled('customer_code'), function ($query) use ($request) {
                    $query->whereHas('facility.customer', function ($query) use ($request) {
                        $query->where('nic', $request->customer_code);
                    });
                });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        $status = $data->status == "inactive"
                            ? '<span class="badge bg-danger">Inactive</span>'
                            : '<span class="badge bg-success">Issued</span>';
                        return $status;
                    })
                    ->addColumn('last_paid', function ($query) {
                        $last_payment = $query->facility->payment_transaction_summaries()
                            ->where('facility_code', $query->facility_code)
                            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            ->latest()
                            ->first();
                        return [
                            'amount' => $last_payment ? $last_payment->credit : '0.0',
                            'date' => $last_payment ? Carbon::parse($last_payment->date)->format('Y-m-d') : '-',
                        ];
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-operation-loan_inactive-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-operation-loan_inactive-inactive')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove" ';
                            $buttons .= 'data-id="' . $data->id . '" ';
                            $buttons .= $data->status !== 'inactivated' ? '' : 'disabled';
                            $buttons .= '><i class="ri ri-task-line"></i></button>';
                        }

                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            return view('leasings::LetterInactive.index', compact('branches'));
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function letter_inactive(Request $request)
    {
        try {
            DB::beginTransaction();

            $letterInactive = LeasingReminderLetter::where('facility_id', $request->facility_id)->latest('id')->first();
            $letterInactive->status = 'inactive';
            $letterInactive->inactive_user = auth()->user()->id;
            $letterInactive->inactive_ip = $ip = $request->getClientIp();
            $letterInactive->inactive_date = Carbon::now();
            $letterInactive->comment = $request->comment;
            $letterInactive->update();
            DB::commit();
            if ($letterInactive) {
                return response()->json(['message' => 'Letter Inactivated', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}

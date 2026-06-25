<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use setasign\Fpdi\Fpdi;
use App\Traits\SendSmsTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use NumberToWords\NumberToWords;
use Illuminate\Support\Facades\DB;
use App\Traits\ArrearsCalculations;
use App\Http\Controllers\Controller;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Modules\BusinessLoan\app\Models\BusinessLoanReminderLetter;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;

class BusinessLoanReminderLetterController extends Controller
{
    use ArrearsCalculations, SendSmsTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = BusinessLoanFacilityDetails::with('customer')
                    ->where('facility_status', 'activated')
                    // ->where('arrears_count','>', 0)
                    ->where('reminder_type', '!=', 'reminder_3')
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
                        $latestLetter = $data->has_reminder_letter()->where('status', '!=', 'inactivated')->latest()->first();

                        $letterType = '1 st Reminder';

                        if ($latestLetter) {
                            switch ($latestLetter->reminder_type) {
                                case 'pending':
                                    $letterType = '1 st Reminder';
                                    break;
                                case 'reminder_1':
                                    $letterType = '2 nd Reminder';
                                    break;
                                case 'reminder_2':
                                    $letterType = 'Termination';
                                    break;
                                case 'reminder_3':
                                    $letterType = '-';
                                    break;
                            }
                        }
                        return $letterType;
                    })->addColumn('last_letter_type', function ($data) {
                        $latestLetter = $data->has_reminder_letter()->latest()->first();

                        $letterType = '-';

                        if ($latestLetter) {
                            switch ($latestLetter->reminder_type) {
                                case 'reminder_1':
                                    $letterType = '1 st Reminder';
                                    break;
                                case 'reminder_2':
                                    $letterType = '2 nd Reminder';
                                    break;
                                case 'reminder_3':
                                    $letterType = 'Termination';
                                    break;
                            }
                        }
                        return $letterType;
                    })
                    ->addColumn('last_issue_date', function ($data) {
                        $latestLetter = $data->has_reminder_letter()->latest()->first();
                        return $latestLetter ? $latestLetter->issue_date : '-';
                    })
                    ->addColumn('last_inactive_date', function ($data) {
                        $latestLetter = $data->has_reminder_letter()->latest()->first();
                        return $latestLetter ? $latestLetter->inactive_date : '-';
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
                        if (auth()->user()->can('micro_loan-document-reminder_letter-print')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnApprove" id="btnLetterApprove" title="Print"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri  ri-printer-fill"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'next_letter_type', 'last_issue_date', 'last_letter_type', 'last_inactive_date'])
                    ->make(true);
            }
            $facilities = BusinessLoanFacilityDetails::with('customer')
                ->where('arrears_amount', '!=', 0)
                ->pluck('facility_code');
            $branches = Branch::all();
            return view('businessloan::Reminder_Letters.index', ['branches' => $branches, 'facilities' => $facilities]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('businessloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $facilityDetail = BusinessLoanFacilityDetails::where('id', $request->id)->first();
            switch ($facilityDetail->reminder_type) {
                case 'pending':
                    $reminder_type = 'reminder_1';
                    break;
                case 'reminder_1':
                    $reminder_type = 'reminder_2';
                    break;
                case 'reminder_2':
                    $reminder_type = 'reminder_3';
                    break;
                case 'reminder_3':
                    $reminder_type = 'termination';
                    break;
                default:
                    $reminder_type = 'reminder_1';
                    break;
            }
            $request->merge([
                'facility_id' => $facilityDetail->id,
                'total_arrears_amount' => $facilityDetail->arrears_amount,
                'default_arrears_amount' => $facilityDetail->default_arrears,
                'loan_balance' => $facilityDetail->current_balance,
                'issue_date' => Carbon::now(),
                'reminder_type' => $reminder_type,
                'status' => 'issued',
                'created_by' => auth()->user()->id,
            ]);

            $facilityDetail->reminder_type = $reminder_type;
            $facilityDetail->update();

            $reminderLetter = $facilityDetail->has_reminder_letter()->latest()->first();

            if ($reminderLetter) {
                $reminderLetter->update(['status' => 'inactivated']);
            }

            $reminderLetter = BusinessLoanReminderLetter::create($request->all());
            // dd($reminderLetter);
            if ($reminderLetter) {
                DB::commit();
                // $this->sendReminderLetterNotification($reminderLetter);
                return response()->json([
                    'message' => 'Reminder Letter Issued',
                    'status' => true,
                    'facility_id' => $facilityDetail->id,
                    'reminder_type' => $reminderLetter->reminder_type
                ], 200);
            } else {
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
        return view('businessloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('businessloan::edit');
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


    public function generatePDF($id)
    {
        try {
            $facility = BusinessLoanFacilityDetails::with('customer')->findOrFail($id);
            $letter = $facility->has_reminder_letter()->latest()->pluck('reminder_type')->first();
            $outputFilePath = resource_path("PDF_Files/BusinessLoan/Reminder/reminder_print.pdf");

            switch ($letter) {
                case 'reminder_1':
                    $originalFilePath = resource_path("PDF_Files/BusinessLoan/Reminder/1st_Reminder.pdf");
                    $this->fill_1s_tReminder($originalFilePath, $outputFilePath, $facility);
                    break;
                case 'reminder_2':
                    $originalFilePath = resource_path("PDF_Files/BusinessLoan/Reminder/2nd_Remander.pdf");
                    $this->fill_2nd_Reminder($originalFilePath, $outputFilePath, $facility);
                    break;
                case 'reminder_3':
                    $originalFilePath = resource_path("PDF_Files/BusinessLoan/Reminder/3rd_Remander.pdf");
                    $this->fill_3rd_tReminder($originalFilePath, $outputFilePath, $facility);
                    break;
                // case 'termination':
                //     $originalFilePath = resource_path("PDF_Files/GroupLoan/Reminder/termination.pdf");
                //     $this->fillTerminationReminder($originalFilePath, $outputFilePath, $facility);
                //     break;
                default:
                    break;
            }
            return response()->file($outputFilePath);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function fill_1s_tReminder($file, $output_path, $facility)
    {
        try {
            $interestArrears = $this->interestArrears($facility);
            $capitalArrears = $this->capitalArrears($facility);
            $totalArrears = $interestArrears +  $capitalArrears;

            $totalPaid = $facility->payment_transaction_summaries->where('facility_code', $facility->facility_code)
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                ->sum('credit');

            $data = $facility;

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $fpdi->SetTitle('Reminder - (' . $data->facility_code . ')');
            $numberToWords = new NumberToWords();
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("arial", "B", 10);
                if ($i == 1) {
                    $fpdi->Text(20, 60.5, $data->customer->title->title, ". ");
                    $fpdi->Text(26, 60.5, $data->customer->full_name);
                    $yPosition = 67.5;
                    $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));

                    // // Combine parts into two lines
                    $line1 = implode(', ', array_slice($addressParts, 0, 2));
                    $line2 = implode(', ', array_slice($addressParts, 2));

                    $fpdi->Text(20, $yPosition, $line1 . ',');
                    $yPosition += 5;
                    $fpdi->Text(20, $yPosition, $line2 . '.');
                    $yPosition += 5;
                    $fpdi->Text(99, 95.5, $data->facility_code);
                    $fpdi->Text(99, 103, number_format($data->facility_amount ?? 0.00, 2, '.', ','));
                    $fpdi->Text(99, 110, number_format($totalArrears ?? 0.00, 2, '.', ','));
                    $fpdi->Text(45, 110, Carbon::now()->format('Y-m-d'));
                }
            }
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function fill_2nd_Reminder($file, $output_path, $facility)
    {
        try {
            $interestArrears = $this->interestArrears($facility);
            $capitalArrears = $this->capitalArrears($facility);
            $totalArrears = $interestArrears +  $capitalArrears;

            $totalPaid = $facility->payment_transaction_summaries->where('facility_code', $facility->facility_code)
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                ->sum('credit');

            $data = $facility;

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $fpdi->SetTitle('Reminder - (' . $data->facility_code . ')');
            $numberToWords = new NumberToWords();
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("arial", "B", 10);
                if ($i == 1) {
                    $fpdi->Text(15, 55, $data->customer->title->title, ". ");
                    $fpdi->Text(20, 55, $data->customer->full_name);
                    $yPosition = 60.5;
                    $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));

                    // // Combine parts into two lines
                    $line1 = implode(', ', array_slice($addressParts, 0, 2));
                    $line2 = implode(', ', array_slice($addressParts, 2));

                    $fpdi->Text(16, $yPosition, $line1 . ',');
                    $yPosition += 5;
                    $fpdi->Text(16, $yPosition, $line2 . '.');
                    $yPosition += 5;
                    $fpdi->Text(105, 88, $data->facility_code);
                    $fpdi->Text(105, 95, number_format($data->facility_amount ?? 0.00, 2, '.', ','));
                    $fpdi->Text(105, 103, number_format($totalArrears ?? 0.00, 2, '.', ','));
                    $fpdi->Text(40, 103, Carbon::now()->format('Y-m-d'));
                }
            }
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function fill_3rd_tReminder($file, $output_path, $facility)
    {
        try {
            $interestArrears = $this->interestArrears($facility);
            $capitalArrears = $this->capitalArrears($facility);
            $totalArrears = $interestArrears +  $capitalArrears;

            $data = $facility;

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $fpdi->SetTitle('Reminder - (' . $data->facility_code . ')');
            $numberToWords = new NumberToWords();
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("arial", "B", 10);
                if ($i == 1) {
                    $fpdi->Text(20, 58.5, $data->customer->title->title, ". ");
                    $fpdi->Text(26, 58.5, $data->customer->full_name);
                    $yPosition = 66.5;
                    $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));

                    // // Combine parts into two lines
                    $line1 = implode(', ', array_slice($addressParts, 0, 2));
                    $line2 = implode(', ', array_slice($addressParts, 2));

                    $fpdi->Text(20, $yPosition, $line1 . ',');
                    $yPosition += 5;
                    $fpdi->Text(20, $yPosition, $line2 . '.');
                    $yPosition += 5;
                    $fpdi->Text(95, 97.5, $data->facility_code);
                    $fpdi->Text(95, 107, number_format($data->facility_amount ?? 0.00, 2, '.', ','));
                    $fpdi->Text(95, 116, number_format($totalArrears ?? 0.00, 2, '.', ','));
                    $fpdi->Text(43, 116, Carbon::now()->format('Y-m-d'));
                }
            }
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }
    public function changeNoFormat($value)
    {
        try {
            return number_format($value, 2, '.', ',');
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function letter_inactive_view(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = BusinessLoanReminderLetter::with('facility', 'facility.customer')->where('status', 'issued');
                $data->when($request->branch_id != 'all', function ($query) use ($request) {
                    $query->whereHas('facility.customer', function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    });
                });
                $data->when($request->letter_type != 'all', function ($query) use ($request) {
                    $query->where('reminder_type', $request->letter_type);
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
                        $status = $data->status == "inactivated"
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
                        if (auth()->user()->can('micro_loan-document-letter_inactive-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->facility->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-document-letter_inactive-inactive')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove" ';
                            $buttons .= 'data-id="' . $data->facility->id . '"  data-letter="' . $data->reminder_type . '" ';
                            $buttons .= $data->status !== 'inactivated' ? '' : 'disabled';
                            $buttons .= '><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-document-reminder_letter-print')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnApprove" id="btnPrint" title="Print"';
                            $buttons .= 'data-id="' . $data->facility_id . '" data-letter="' . $data->reminder_type . '" ><i class="ri  ri-printer-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            return view('businessloan::LetterInactive.index', ['branches' =>  $branches]);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function letter_inactive(Request $request)
    {
        try {
            DB::beginTransaction();
            $letterInactive = BusinessLoanReminderLetter::where('facility_id', $request->facility_id)->where('reminder_type', $request->letter)->latest()->first();
            $letterInactive->status = 'inactivated';
            $letterInactive->inactive_user = auth()->user()->id;
            $letterInactive->ip = $ip = $request->getClientIp();
            $letterInactive->inactive_date = Carbon::now();
            $letterInactive->comment = $request->comment;
            $letterInactive->updated_by = auth()->user()->id;
            $letterInactive->update();

            $letterInactive->facility()->update([
                'reminder_type' => 'pending'
            ]);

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

    public function sendReminderLetterNotification($reminderLetter)
    {
        try {
            $number = $reminderLetter->facility->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $reminderLetter->facility->customer->title->title . "." . $reminderLetter->facility->customer->name_with_initial . ",this is a reminder that you have an outstamding debt of " . number_format($reminderLetter->total_arrears_amount, 2) . " that is now 21 days overdue.Please clear your dues at the earliest to avoid any further consequences.Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}

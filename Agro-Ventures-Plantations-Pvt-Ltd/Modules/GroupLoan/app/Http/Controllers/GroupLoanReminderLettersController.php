<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use NumberToWords\NumberToWords;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Traits\ArrearsCalculations;
use App\Http\Controllers\Controller;
use App\Traits\SendSmsTrait;
use Modules\Admin\app\Models\Branch;
use Illuminate\Support\Facades\Storage;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanReminderLetters;
use Modules\GroupLoan\app\Http\Requests\GroupLoanReminderLettersRequest;

class GroupLoanReminderLettersController extends Controller
{
    use ArrearsCalculations, SendSmsTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-document-reminder_letter-view|micro_loan-document-reminder_letter-print', ['only' => ['index', 'show']]);

        $this->middleware('permission:micro_loan-document-letter_inactive-view', ['only' => ['letter_inactive_view']]);
        $this->middleware('permission:micro_loan-document-letter_inactive-inactive', ['only' => ['letter_inactive']]);
    }
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = GroupLoanFacilityDetail::with('customer')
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
            $facilities = GroupLoanFacilityDetail::with('customer')
                ->where('arrears_amount', '!=', 0)
                ->pluck('facility_code');
            $branches = Branch::all();
            return view('grouploan::Reminder_Letters.index', ['branches' => $branches, 'facilities' => $facilities]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $facilityDetail = GroupLoanFacilityDetail::where('id', $request->id)->first();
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

            $reminderLetter = GroupLoanReminderLetters::create($request->all());
            if ($reminderLetter) {
                DB::commit();
                $this->sendReminderLetterNotification($reminderLetter);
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    public function generatePDF($id)
    {
        try {
            $facility = GroupLoanFacilityDetail::with('customer')->findOrFail($id);
            $letter = $facility->has_reminder_letter()->latest()->pluck('reminder_type')->first();
            $outputFilePath = resource_path("PDF_Files/GroupLoan/Reminder/reminder_print.pdf");

            switch ($letter) {
                case 'reminder_1':
                    $originalFilePath = resource_path("PDF_Files/GroupLoan/Reminder/1st_Reminder1.pdf");
                    $this->fillReminder($originalFilePath, $outputFilePath, $facility);
                    break;
                case 'reminder_2':
                    $originalFilePath = resource_path("PDF_Files/GroupLoan/Reminder/2nd_Remander2.pdf");
                    $this->fillReminder($originalFilePath, $outputFilePath, $facility);
                    break;
                case 'reminder_3':
                    $originalFilePath = resource_path("PDF_Files/GroupLoan/Reminder/3rd_Remander3.pdf");
                    $this->fillNoticeReminder($originalFilePath, $outputFilePath, $facility);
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

    public function fillReminder($file, $output_path, $facility)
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
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("arial", "B", 10);
                if ($i == 1) {
                    // $fpdi->Text(175, 46.5, $data->facility_code);
                    $fpdi->Text(169, 40.5, Carbon::now()->format('Y-m-d'));
                    $fpdi->Text(15, 51.5, $data->customer->title->title, ". ");
                    $fpdi->Text(22, 51.5, $data->customer->full_name);
                    $yPosition = 57.5;
                    $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));

                    // Combine parts into two lines
                    $line1 = implode(', ', array_slice($addressParts, 0, 2));
                    $line2 = implode(', ', array_slice($addressParts, 2));

                    $fpdi->Text(15, $yPosition, $line1 . ',');
                    $yPosition += 5;
                    $fpdi->Text(15, $yPosition, $line2 . '.');
                    $yPosition += 5;

                    $fpdi->Text(20, 89, $data->customer->code);
                    $fpdi->Text(61, 89, $data->grunting_date);
                    $fpdi->Text(136.5, 89, $this->changeNoFormat($data->facility_amount));
                    $fpdi->Text(15, 94, $this->changeNoFormat($data->installment));
                    $fpdi->Text(64.5, 94, $this->changeNoFormat($totalArrears ?? 0.00));

                    $fpdi->Text(171, 188, Carbon::now()->format('Y-m-d'));
                    $fpdi->Text(43, 206, $data->customer->code);
                    $fpdi->Text(148.5, 206, $data->grunting_date);
                    $text2 = ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->facility_amount)));
                    $fpdi->Text(17, 211, $text2);
                    $fpdi->Text(93.5, 211, $this->changeNoFormat($data->facility_amount));
                    $fpdi->Text(70.5, 215, $data->arrears_count);
                    $fpdi->Text(98.5, 215, $this->changeNoFormat($totalArrears ?? 0.00));
                }
            }
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function fillNoticeReminder($file, $output_path, $facility)
    {
        try {
            $interestArrears = $this->interestArrears($facility);
            $capitalArrears = $this->capitalArrears($facility);
            $totalArrears = $interestArrears +  $capitalArrears;

            $totalPaid = $facility->payment_transaction_summaries->where('facility_code', $facility->facility_code)->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                ->sum('credit');

            $data = $facility;

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $fpdi->SetTitle('Reminder - (' . $data->facility_code . ')');
            $numberToWords = new NumberToWords();
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("arial", "B", 10);
                if ($i == 1) {
                    $fpdi->Text(178, 37, Carbon::now()->format('Y-m-d'));
                    $fpdi->Text(15, 46.5, $data->customer->title->title, ". ");
                    $fpdi->Text(22, 46.5, $data->customer->full_name);
                    $yPosition = 52.5;
                    $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));

                    // Combine parts into two lines
                    $line1 = implode(', ', array_slice($addressParts, 0, 2));
                    $line2 = implode(', ', array_slice($addressParts, 2));

                    $fpdi->Text(15, $yPosition, $line1 . ',');
                    $yPosition += 5;
                    $fpdi->Text(15, $yPosition, $line2 . '.');
                    $yPosition += 5;

                    $fpdi->Text(130, 78, $this->changeNoFormat($totalArrears ?? 0.00));
                    $fpdi->Text(119, 84, $this->changeNoFormat($data->current_balance));
                    $fpdi->Text(156, 152.5, $data->mapping?->guarantor1?->full_name ?? '-');
                    $fpdi->Text(156, 159.5, $data->mapping?->guarantor2?->full_name ?? '-');

                    $fpdi->Text(60, 192.5,  $data->facility_code . " / " . "(" .  $data->customer->code . ")");
                    $fpdi->Text(50, 201.5, $this->changeNoFormat($totalArrears ?? 0.00));
                    $fpdi->Text(27, 210, $this->changeNoFormat($data->current_balance));

                    $fpdi->Text(148, 279.5, $data->mapping?->guarantor1?->full_name ?? '-');
                    $fpdi->Text(148, 286.5, $data->mapping?->guarantor2?->full_name ?? '-');
                }
            }
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    // public function fillTerminationReminder($file, $output_path, $facility)
    // {
    //     try {
    //         $interestArrears = $this->interestArrears($facility);
    //         $capitalArrears = $this->capitalArrears($facility);
    //         $totalArrears = $interestArrears +  $capitalArrears;

    //         $totalPaid = $facility->payment_transaction_summaries->where('facility_code', $facility->facility_code)->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
    //             ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
    //             ->sum('credit');

    //         $data = $facility;

    //         $fpdi = new FPDI;
    //         $count = $fpdi->setSourceFile($file);
    //         $fpdi->SetTitle('Reminder - (' . $data->facility_code . ')');
    //         $numberToWords = new NumberToWords();
    //         $numberTransformer = $numberToWords->getNumberTransformer('en');
    //         for ($i = 1; $i <= $count; $i++) {
    //             $template = $fpdi->importPage($i);
    //             $size = $fpdi->getTemplateSize($template);
    //             $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
    //             $fpdi->useTemplate($template);

    //             $fpdi->SetFont("arial", "B", 10);
    //             if ($i == 1) {
    //                 $fpdi->Text(25, 42.5, $data->customer->title->title, ". ");
    //                 $fpdi->Text(31, 42.5, $data->customer->full_name);
    //                 $yPosition = 48.5;
    //                 $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));
    //                 $lastIndex = array_key_last($addressParts);

    //                 foreach ($addressParts as $index => $part) {
    //                     $separator = ($index == $lastIndex) ? '.' : ',';
    //                     $fpdi->Text(25, $yPosition, trim($part) . $separator);
    //                     $yPosition += 5;
    //                 }

    //                 $fpdi->Text(165, 60.5, Carbon::now()->format('Y-m-d'));
    //                 $fpdi->Text(126, 113, $data->facility_code);
    //                 $fpdi->Text(126, 121, $data->customer->full_name);
    //                 $fpdi->Text(126, 128, $this->changeNoFormat($data->facility_amount));
    //                 $fpdi->Text(126, 134, $this->changeNoFormat($totalArrears ?? 0.00));
    //                 $fpdi->Text(126, 140.5, $this->changeNoFormat($this->calculatePortfolioInterest($facility)));
    //                 $fpdi->SetFont("arial", "", 10);


    //                 $fpdi->Text(26, 256.5, $data->mapping->guarantor1->full_name . " (" . $data->mapping->guarantor1->nic . ")");
    //                 $fpdi->Text(26, 267.5, $data->mapping->guarantor2->full_name . " (" . $data->mapping->guarantor2->nic . ")");
    //             }
    //             if ($i == 2) {
    //                 $fpdi->Text(25, 42.5, $data->customer->title->title, ". ");
    //                 $fpdi->Text(31, 42.5, $data->customer->full_name);
    //                 $yPosition = 48.5;
    //                 $addressParts = array_filter(array_map('trim', explode(',', $data->customer->permanent_address)));
    //                 $lastIndex = array_key_last($addressParts);

    //                 foreach ($addressParts as $index => $part) {
    //                     $separator = ($index == $lastIndex) ? '.' : ',';
    //                     $fpdi->Text(25, $yPosition, trim($part) . $separator);
    //                     $yPosition += 5;
    //                 }
    //                 $fpdi->Text(165, 65.5, Carbon::now()->format('Y-m-d'));
    //                 $fpdi->Text(133, 118.5, $data->facility_code);
    //                 $fpdi->Text(133, 126, $data->customer->full_name);
    //                 $fpdi->Text(133, 133, $this->changeNoFormat($data->facility_amount));
    //                 $fpdi->Text(133, 141, $this->changeNoFormat($totalArrears ?? 0.00));
    //                 $fpdi->Text(133, 148.5, $this->changeNoFormat($this->calculatePortfolioInterest($facility)));

    //                 $fpdi->SetFont("arial", "", 10);

    //                 $fpdi->Text(26, 248.8, $data->mapping->guarantor1->full_name . " (" . $data->mapping->guarantor1->nic . ")");
    //                 $fpdi->Text(26, 260.5, $data->mapping->guarantor2->full_name . " (" . $data->mapping->guarantor2->nic . ")");
    //             }
    //             if ($i == 3) {
    //                 $fpdi->Text(25, 42.5, $data->mapping->guarantor1->title->title, ". ");
    //                 $fpdi->Text(32, 42.5, $data->mapping->guarantor1->full_name);
    //                 $yPosition = 48.5;
    //                 $addressParts = array_filter(array_map('trim', explode(',', $data->mapping->guarantor1->permanent_address)));
    //                 $lastIndex = array_key_last($addressParts);

    //                 foreach ($addressParts as $index => $part) {
    //                     $separator = ($index == $lastIndex) ? '.' : ',';
    //                     $fpdi->Text(25, $yPosition, trim($part) . $separator);
    //                     $yPosition += 5;
    //                 }
    //                 $fpdi->Text(165, 60.5, Carbon::now()->format('Y-m-d'));
    //                 $fpdi->Text(125, 117, $data->facility_code);
    //                 $fpdi->Text(125, 124, $data->customer->full_name);
    //                 $fpdi->Text(125, 130, $this->changeNoFormat($data->facility_amount));
    //                 $fpdi->Text(125, 136, $this->changeNoFormat($totalArrears ?? 0.00));
    //                 $fpdi->Text(125, 143.5, $this->changeNoFormat($this->calculatePortfolioInterest($facility)));
    //                 $fpdi->SetFont("arial", "", 10);


    //                 $fpdi->Text(26, 256.5, $data->mapping->guarantor1->full_name . " (" . $data->mapping->guarantor1->nic . ")");
    //                 $fpdi->Text(26, 267.5, $data->mapping->guarantor2->full_name . " (" . $data->mapping->guarantor2->nic . ")");
    //             }
    //             if ($i == 4) {
    //                 $fpdi->Text(25, 42.5, $data->mapping->guarantor1->title->title, ". ");
    //                 $fpdi->Text(32, 42.5, $data->mapping->guarantor1->full_name);
    //                 $yPosition = 48.5;
    //                 $addressParts = array_filter(array_map('trim', explode(',', $data->mapping->guarantor1->permanent_address)));
    //                 $lastIndex = array_key_last($addressParts);

    //                 foreach ($addressParts as $index => $part) {
    //                     $separator = ($index == $lastIndex) ? '.' : ',';
    //                     $fpdi->Text(25, $yPosition, trim($part) . $separator);
    //                     $yPosition += 5;
    //                 }
    //                 $fpdi->Text(165, 65.5, Carbon::now()->format('Y-m-d'));
    //                 $fpdi->Text(137, 119.5, $data->facility_code);
    //                 $fpdi->Text(137, 127.5, $data->customer->full_name);
    //                 $fpdi->Text(137, 136.5, $this->changeNoFormat($data->facility_amount));
    //                 $fpdi->Text(137, 144.5, $this->changeNoFormat($totalArrears ?? 0.00));
    //                 $fpdi->Text(137, 151.8, $this->changeNoFormat($this->calculatePortfolioInterest($facility)));

    //                 $fpdi->SetFont("arial", "", 10);

    //                 $fpdi->Text(26, 246.5, $data->mapping->guarantor1->full_name . " (" . $data->mapping->guarantor1->nic . ")");
    //                 $fpdi->Text(26, 260.8, $data->mapping->guarantor2->full_name . " (" . $data->mapping->guarantor2->nic . ")");
    //             }
    //             if ($i == 5) {
    //                 $fpdi->Text(25, 42.5, $data->mapping->guarantor2->title->title, ". ");
    //                 $fpdi->Text(32, 42.5, $data->mapping->guarantor2->full_name);
    //                 $yPosition = 48.5;
    //                 $addressParts = array_filter(array_map('trim', preg_split('/,\s*/', $data->mapping->guarantor2->permanent_address)));

    //                 $lastIndex = array_key_last($addressParts);

    //                 foreach ($addressParts as $index => $part) {
    //                     $separator = ($index == $lastIndex) ? '.' : ',';
    //                     $fpdi->Text(25, $yPosition, trim($part) . $separator);
    //                     $yPosition += 5;
    //                 }
    //                 $fpdi->Text(164.5, 58.5, Carbon::now()->format('Y-m-d'));
    //                 $fpdi->Text(125, 118.5, $data->facility_code);
    //                 $fpdi->Text(125, 125.5, $data->customer->full_name);
    //                 $fpdi->Text(125, 131.5, $this->changeNoFormat($data->facility_amount));
    //                 $fpdi->Text(125, 137.5, $this->changeNoFormat($totalArrears ?? 0.00));
    //                 $fpdi->Text(125, 144.8, $this->changeNoFormat($this->calculatePortfolioInterest($facility)));

    //                 $fpdi->SetFont("arial", "", 10);

    //                 $fpdi->Text(26, 255.5, $data->mapping->guarantor1->full_name . " (" . $data->mapping->guarantor1->nic . ")");
    //                 $fpdi->Text(26, 266.5, $data->mapping->guarantor2->full_name . " (" . $data->mapping->guarantor2->nic . ")");
    //             }
    //             if ($i == 6) {
    //                 $fpdi->Text(25, 42.5, $data->mapping->guarantor2->title->title, ". ");
    //                 $fpdi->Text(32, 42.5, $data->mapping->guarantor2->full_name);
    //                 $yPosition = 48.5;
    //                 $addressParts = array_filter(array_map('trim', explode(',', $data->mapping->guarantor2->permanent_address)));
    //                 $lastIndex = array_key_last($addressParts);

    //                 foreach ($addressParts as $index => $part) {
    //                     $separator = ($index == $lastIndex) ? '.' : ',';
    //                     $fpdi->Text(25, $yPosition, trim($part) . $separator);
    //                     $yPosition += 5;
    //                 }
    //                 $fpdi->Text(165, 59.5, Carbon::now()->format('Y-m-d'));
    //                 $fpdi->Text(136.5, 119.5, $data->facility_code);
    //                 $fpdi->Text(136.5, 126, $data->customer->full_name);
    //                 $fpdi->Text(136.5, 133, $this->changeNoFormat($data->facility_amount));
    //                 $fpdi->Text(136.5, 141, $this->changeNoFormat($totalArrears ?? 0.00));
    //                 $fpdi->Text(136.5, 148.8, $this->changeNoFormat($this->calculatePortfolioInterest($facility)));

    //                 $fpdi->SetFont("arial", "", 10);

    //                 $fpdi->Text(26, 252.5, $data->mapping->guarantor1->full_name . " (" . $data->mapping->guarantor1->nic . ")");
    //                 $fpdi->Text(26, 263.8, $data->mapping->guarantor2->full_name . " (" . $data->mapping->guarantor2->nic . ")");
    //             }
    //         }
    //         // dd($data->mapping->guarantor1->full_name);
    //         return $fpdi->Output($output_path, 'I');
    //     } catch (\Throwable $th) {
    //         dd($th);
    //     }
    // }

    public function changeNoFormat($value)
    {
        try {
            return number_format($value, 2, '.', ',');
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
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
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function letter_inactive_view(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = GroupLoanReminderLetters::with('facility', 'facility.customer')->where('status', 'issued');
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
            return view('grouploan::LetterInactive.index', ['branches' =>  $branches]);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function letter_inactive(Request $request)
    {
        try {
            DB::beginTransaction();
            $letterInactive = GroupLoanReminderLetters::where('facility_id', $request->facility_id)->where('reminder_type', $request->letter)->latest()->first();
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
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

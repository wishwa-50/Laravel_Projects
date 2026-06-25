<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use NumberToWords\NumberToWords;
use App\Http\Controllers\Controller;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Modules\GroupLoan\app\Traits\GetLoanSchedule;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoaFacilityHasBankDetails;

class GroupLoanAgreementController extends Controller
{
    use GetLoanSchedule;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = GroupLoanFacilityDetail::with('customer')
                    ->whereIn('facility_status', ['activated'])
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
                            $query->where('nic', $request->customer_code);
                        });
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        // if (auth()->user()->can('micro_loan-document-agreement-view')) {
                        //     $buttons .= '<button class="btn btn-sm m-1 btn-danger btnView" id="btnView"';
                        //     $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        // }
                        if (auth()->user()->can('micro_loan-document-agreement-print')) {
                            // if ($data->agreement_status == 'pending') {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnPrint" id="btnPrint" title="Print"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri  ri-printer-fill"></i></button>';
                            // }
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            $branches = Branch::all();
            return view('grouploan::Agreement.index', ['branches' => $branches]);
        } catch (\Throwable $th) {
            dd($th);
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
    public function store(Request $request): RedirectResponse
    {
        //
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

    public function printAgreement($type, $id)
    {
        try {
            $outputDirectory = resource_path("PDF_Files/GroupLoan/Agreement/");
            $sinhalaFilePath = "{$outputDirectory}Loan agreement - Sinhala new.pdf";
            $tamilFilePath = "{$outputDirectory}Loan agreement- Tamil new.pdf";
            $outputSinhalaPath = "{$outputDirectory}Loan agreement - Sinhala new.pdf";
            $outputTamilPath = "{$outputDirectory}Agreement_print_tamil.pdf";

            if ($type === 'sinhala' || $type === 'both') {
                $this->fillSinhalaAgreement($sinhalaFilePath, $outputSinhalaPath, $id);
            }


            if ($type === 'tamil' || $type === 'both') {
                $this->fillTamilAgreement($tamilFilePath, $outputTamilPath, $id);
            }

            if ($type === 'both') {
                $zipFilePath = "{$outputDirectory}GroupLoan_Agreements.zip";
                $zip = new \ZipArchive();

                if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                    $zip->addFile($outputSinhalaPath, 'Agreement_Sinhala.pdf');
                    $zip->addFile($outputTamilPath, 'Agreement_Tamil.pdf');
                    $zip->close();
                } else {
                    return response()->json(['message' => 'Failed to create ZIP file'], 500);
                }
            }
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function fillSinhalaAgreement($file, $output_path, $id)
    {
        try {
            $data = GroupLoanFacilityDetail::find($id);

            if ($data->document_fee?->value_type === 'rate') {
                $loanCharges = ($data->facility_amount * $data->document_fee->value) / 100 ?? 0;
            } else {
                $loanCharges = $data->document_fee?->value ?? 0;
            }

            if ($data->service_fee?->value_type === 'rate') {
                $loanServiceCharges = ($data->facility_amount * $data->service_fee->value) / 100 ?? 0;
            } else {
                $loanServiceCharges = $data->service_fee?->value ?? 0;
            }

            $data->agreement_status = 'printed';
            $data->issue_date = Carbon::now()->format('y-m-d');
            $data->update();

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $fpdi->SetTitle('Agreement - (' . $data->facility_code . ')');
            $numberToWords = new NumberToWords();
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("helvetica", "", 10);
                if ($i == 1) {
                    $fpdi->Text(158.5, 55.5, $data->facility_code);
                    $fpdi->Text(42.5, 79.5, $data->customer->permanent_address);
                    $fpdi->Text(29, 84.5, $data->customer->full_name);
                    $fpdi->Text(74, 108.5, number_format($data->facility_amount, 2));
                    $text2 = ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->facility_amount)));
                    $fpdi->Text(130, 108, $text2);
                    $fpdi->Text(83, 113.5, Carbon::parse($data->grunting_date)->format('y'));
                    $fpdi->Text(107, 113.5, Carbon::parse($data->grunting_date)->format('F'));
                    $fpdi->Text(152, 113.5, Carbon::parse($data->grunting_date)->format('d'));
                    $fpdi->Text(38, 141.5, number_format($data->facility_amount, 2));
                    $fpdi->Text(127, 141.5, ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->interest_rate))));
                    $fpdi->Text(160, 141.5, $data->interest_rate);
                    $fpdi->Text(143, 166.5, $data->od_rate . '  Percent');

                    switch ($data->repayment_type) {
                        case 'weekly':
                            $fpdi->Text(52, 152.5, $data->period . ' (Weeks)');
                            $fpdi->Text(152, 146.5, number_format($data->installment, 2));
                            // $fpdi->Text(79, 48, Carbon::parse(Arr::first($this->calculateLoan($data))['due_date'])->format('Y-m-d'));
                            break;
                        case 'monthly':
                            $fpdi->Text(52, 152.5, $data->period);
                            $fpdi->Text(152, 146.5, number_format($data->installment, 2));
                            // $fpdi->Text(79, 48, Carbon::parse(Arr::first($this->calculateLoan($data))['due_date'])->format('d'));
                            break;
                        case 'by_weekly':
                            $fpdi->Text(52, 152.5, $data->period . ' (By Weeks)');
                            $fpdi->Text(152, 146.5, number_format($data->installment, 2));
                            break;
                        case 'daily':
                            $fpdi->Text(52, 152.5, $data->period . ' (Days)');
                            $fpdi->Text(152, 146.5, number_format($data->installment, 2));
                            break;
                    }

                    $fpdi->Text(35,196.5, $data->customer->full_name);
                    $fpdi->Text(55,229.5, $data->customer->full_name);
                    $fpdi->Text(37, 234.5, Carbon::now()->format('y'));
                    $fpdi->Text(70, 234.5, Carbon::now()->format('F'));
                    $fpdi->Text(97, 234.5, Carbon::now()->format('d'));
                    $fpdi->Text(135,234.5, $data->customer->branch->name);

                    $fpdi->Text(65, 268.5, $data->mapping?->guarantor1->name_with_initial); 
                    $fpdi->Text(65, 275.5, $data->mapping?->guarantor1->nic);

                    $fpdi->Text(155, 268.5, $data->mapping?->guarantor2->name_with_initial);  
                    $fpdi->Text(155, 275.5, $data->mapping?->guarantor2->nic);

                    $fpdi->Text(51.8, 304.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->full_name);
                    $fpdi->Text(51.8, 311.5, $data->customer->last_family_detail_micro->center->fdo?->userDetails?->designation?->designation);
                    $fpdi->Text(51.8, 318.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->nic);
                    $fpdi->Text(51.8, 332.5, Carbon::now()->format('Y m d'));
                }
                if ($i == 2) {
                    $fpdi->Text(158.5, 55.5, $data->facility_code);

                    $fpdi->Text(54.8, 74.5, $data->mapping?->guarantor1->permanent_address??'');
                    $fpdi->Text(26.8, 83.5, $data->mapping?->guarantor1->full_name??'');

                    $fpdi->Text(26.8, 90.5, $data->mapping?->guarantor2->permanent_address??'');
                    $fpdi->Text(26.8, 98.5, $data->mapping?->guarantor2->full_name??'');

                    $fpdi->Text(92.8, 129.5, Carbon::now()->format('Y m d'));
                    $fpdi->Text(159.8, 129.5,  number_format($data->facility_amount, 2));
                    $fpdi->Text(26.8, 136.5,  ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->facility_amount))));
                    $fpdi->Text(26.8, 144.5,  $data->customer->permanent_address);
                    $fpdi->Text(26.8, 152.5,  $data->customer->full_name);
                    $fpdi->Text(122, 159.5, ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->interest_rate))));
                    $fpdi->Text(139, 159.5, $data->interest_rate);

                    $fpdi->Text(96.8, 174.5, $data->mapping?->guarantor1->permanent_address??'');
                    $fpdi->Text(41.8, 181.5, $data->mapping?->guarantor1->full_name??'-');

                    $fpdi->Text(32.8, 189.5, $data->mapping?->guarantor2->permanent_address??'-');
                    $fpdi->Text(26.8, 195.5, $data->mapping?->guarantor2->full_name??'-');

                    $fpdi->Text(60.8, 241.5, $data->mapping?->guarantor1->full_name??'-');
                    $fpdi->Text(31.8, 248.5, $data->mapping?->guarantor2->full_name??'-');
                    $fpdi->Text(174, 248.5, Carbon::now()->format('y'));
                    $fpdi->Text(28, 253.5, Carbon::now()->format('F'));
                    $fpdi->Text(75, 253.5, Carbon::now()->format('d'));
                    $fpdi->Text(102,253.5, $data->customer->branch->name);

                    $fpdi->Text(51.8, 311.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->full_name);
                    $fpdi->Text(51.8, 318.5, $data->customer->last_family_detail_micro->center->fdo?->userDetails?->designation?->designation);
                    $fpdi->Text(140.8, 318.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->nic);
                    $fpdi->Text(140.8, 325.5, Carbon::now()->format('Y m d'));
                }
            }
            $filename = 'Agreement - (' . $data->facility_code . ').pdf';

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            ob_clean();
            flush();

            return $fpdi->Output($filename, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }
    // public function fillTamilAgreement($file, $output_path, $id)
    // {
    //     try {
    //         $data = GroupLoanFacilityDetail::find($id);

    //         if ($data->document_fee?->value_type === 'rate') {
    //             $loanCharges = ($data->facility_amount * $data->document_fee->value) / 100 ?? 0;
    //         } else {
    //             $loanCharges = $data->document_fee?->value ?? 0;
    //         }

    //         if ($data->service_fee?->value_type === 'rate') {
    //             $loanServiceCharges = ($data->facility_amount * $data->service_fee->value) / 100 ?? 0;
    //         } else {
    //             $loanServiceCharges = $data->service_fee?->value ?? 0;
    //         }

    //         $data->agreement_status = 'printed';
    //         $data->issue_date = Carbon::now()->format('y-m-d');
    //         $data->update();

    //         $fpdi = new FPDI;
    //         $count = $fpdi->setSourceFile($file);
    //         $fpdi->SetTitle('Agreement - (' . $data->facility_code . ')');
    //         $numberToWords = new NumberToWords();
    //         $numberTransformer = $numberToWords->getNumberTransformer('en');
    //         for ($i = 1; $i <= $count; $i++) {
    //             $template = $fpdi->importPage($i);
    //             $size = $fpdi->getTemplateSize($template);
    //             $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
    //             $fpdi->useTemplate($template);

    //             $fpdi->SetFont("helvetica", "", 10);
    //             if ($i == 1) {
    //                 $fpdi->Text(169.5, 9.5, $data->customer->code);
    //                 $fpdi->Text(167.5, 30.5, $data->facility_code);
    //                 // $fpdi->SetFont("helvetica", "", 8.7);
    //                 // $fpdi->Text(141.5, 52.5, $data->facility_code);
    //                 $fpdi->Text(137.5, 44, $data->grunting_date);
    //                 $fpdi->Text(70.5, 48.5, $data->customer->branch->address);
    //                 $fpdi->SetFont("helvetica", "", 10);
    //                 $fpdi->Text(38, 80.8, $data->customer->permanent_address);
    //                 $fpdi->Text(29, 85.5, $data->customer->full_name);
    //             }
    //             if ($i == 2) {
    //                 $fpdi->Text(169.5, 9.5, $data->customer->code);
    //             }
    //             if ($i == 3) {
    //                 $fpdi->Text(169.5, 9.5, $data->customer->code);
    //                 $fpdi->Text(44, 33.8, $data->customer->full_name);
    //                 $fpdi->Text(52.8, 40.5, $data->customer->nic);

    //                 $fpdi->Text(52, 157.5, $data->mapping?->guarantor1->full_name);
    //                 $fpdi->Text(62.8, 162.5, $data->mapping?->guarantor1->nic);
    //                 $fpdi->Text(56.8, 167.5, $data->mapping?->guarantor1->permanent_address);

    //                 $fpdi->Text(52, 206.5, $data->mapping?->guarantor2->full_name);
    //                 $fpdi->Text(62.8, 211.5, $data->mapping?->guarantor2->nic);
    //                 $fpdi->Text(56.8, 216.5, $data->mapping?->guarantor2->permanent_address);

    //                 $fpdi->Text(30.8, 265.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->full_name);
    //                 $fpdi->Text(42.8, 271.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->nic);

    //                 $fpdi->Text(120.8, 265.5, $data->has_facility_cash_out?->cashRegister->user->userDetails->full_name);
    //                 $fpdi->Text(132.8, 271.5, $data->has_facility_cash_out?->cashRegister->user->userDetails->nic);
    //             }
    //             if ($i == 4) {
    //                 $fpdi->Text(169.5, 9.5, $data->customer->code);
    //                 switch ($data->repayment_type) {
    //                     case 'weekly':
    //                         $fpdi->Text(135, 60, $data->period . ' (Weeks)');
    //                         $fpdi->Text(55.5, 69, number_format($data->installment, 2));
    //                         $fpdi->Text(98.5, 56, Carbon::parse(Arr::first($this->calculateLoan($data))['due_date'])->format('Y-m-d'));
    //                         break;
    //                     case 'monthly':
    //                         $fpdi->Text(135, 60, $data->period);
    //                         $fpdi->Text(55.5, 69, number_format($data->installment, 2));
    //                         $fpdi->Text(98.5, 56, Carbon::parse(Arr::first($this->calculateLoan($data))['due_date'])->format('d'));
    //                         break;
    //                     case 'by_weekly':
    //                         $fpdi->Text(135, 60, $data->period . ' (By Weeks)');
    //                         $fpdi->Text(55.5, 69, number_format($data->installment, 2));
    //                         break;
    //                     case 'daily':
    //                         $fpdi->Text(135, 60, $data->period . ' (Days)');
    //                         $fpdi->Text(55.5, 69, number_format($data->installment, 2));
    //                         break;
    //                 }

    //                 $fpdi->Text(79, 42.5, number_format($data->facility_amount, 2));
    //                 $fpdi->Text(170, 42.5, $data->facility_code);
    //                 $fpdi->Text(79, 47.5, $data->interest_rate . '%');
    //                 $fpdi->Text(138, 50.5, $data?->od_rate . '%' ?? '-');
    //                 $fpdi->Text(95, 65.5, number_format($data->agreed_amount, 2));

    //                 $fpdi->Text(51, 87.8, $data->customer->permanent_address);
    //                 $fpdi->Text(51, 91.8, $data->customer->nic);
    //                 $fpdi->Text(120.5, 91.8, $data->customer->full_name);
    //                 $fpdi->Text(51, 95.8, $data->customer->branch->address);

    //                 $fpdi->Text(17, 108.5, ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->facility_amount))));
    //                 $fpdi->Text(118, 108.5, number_format($data->facility_amount, 2));

    //                 $fpdi->Text(76, 127.5, $data->period);

    //                 $fpdi->Text(68, 130.8, ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->interest_rate) . ' Percent')));
    //                 $fpdi->Text(132, 130.8, $data->interest_rate);

    //                 $fpdi->Text(72, 135.5, ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->facility_amount))));
    //                 $fpdi->Text(175, 135.5, number_format($data->facility_amount, 2));

    //                 $fpdi->Text(52, 214.5, $data->mapping?->guarantor1->full_name);
    //                 $fpdi->Text(62.8, 218.5, $data->mapping?->guarantor1->nic);
    //                 $fpdi->Text(56.8, 222.5, $data->mapping?->guarantor1->permanent_address);

    //                 $fpdi->Text(52, 230.5, $data->mapping?->guarantor2->full_name);
    //                 $fpdi->Text(62.8, 234.5, $data->mapping?->guarantor2->nic);
    //                 $fpdi->Text(56.8, 238.5, $data->mapping?->guarantor2->permanent_address);

    //                 $fpdi->Text(30.8, 263.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->full_name);
    //                 $fpdi->Text(42.8, 270.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->nic);

    //                 $fpdi->Text(120.8, 263.5, $data->has_facility_cash_out?->cashRegister->user->userDetails->full_name);
    //                 $fpdi->Text(132.8, 270.5, $data->has_facility_cash_out?->cashRegister->user->userDetails->nic);
    //             }
    //             if ($i == 5) {
    //                 $fpdi->Text(169.5, 9.5, $data->customer->code);
    //                 $fpdi->Text(42, 43.5, $data->facility_code);

    //                 $fpdi->Text(26.8, 61.5, $data->mapping?->guarantor1->permanent_address);
    //                 $fpdi->Text(25.8, 65.5, $data->mapping?->guarantor1->nic);
    //                 $fpdi->Text(80.8, 65.5, $data->mapping?->guarantor2->full_name);

    //                 $fpdi->Text(26.8, 69.5, $data->mapping?->guarantor2->permanent_address);
    //                 $fpdi->Text(25.8, 73.5, $data->mapping?->guarantor2->nic);
    //                 $fpdi->Text(78.8, 73.5, $data->mapping?->guarantor2->full_name);

    //                 $fpdi->Text(19, 90.5, $data->grunting_date);

    //                 $fpdi->Text(34, 109.8, $data->customer->permanent_address);
    //                 $fpdi->Text(36.5, 113.8, $data->customer->full_name);
    //                 $fpdi->Text(36, 117.8, $data->customer->nic);

    //                 $fpdi->Text(97.5, 117.8, $data->grunting_date);

    //                 $fpdi->Text(36, 126.5, ucwords(str_replace('-', ' ', $numberTransformer->toWords($data->facility_amount) . ' Only')));
    //                 $fpdi->Text(129, 126.5, number_format($data->facility_amount, 2));

    //                 $fpdi->Text(89, 145.5, number_format($data->facility_amount, 2));
    //                 $fpdi->Text(80, 153.5, $data->customer->full_name);
    //                 $fpdi->Text(122, 185.5, $data->grunting_date);
    //             }
    //             if ($i == 6) {
    //                 $fpdi->Text(169.5, 9.5, $data->customer->code);
    //                 $fpdi->Text(35, 63.5, $data->grunting_date);
    //                 $fpdi->Text(85, 63.5,  $data->customer->branch->address);

    //                 $fpdi->Text(52, 86.5, $data->mapping?->guarantor1->full_name);
    //                 $fpdi->Text(62.8, 91.5, $data->mapping?->guarantor1->nic);
    //                 $fpdi->Text(56.8, 95.5, $data->mapping?->guarantor1->permanent_address);

    //                 $fpdi->Text(52, 109.5, $data->mapping?->guarantor2->full_name);
    //                 $fpdi->Text(62.8, 114.5, $data->mapping?->guarantor2->nic);
    //                 $fpdi->Text(56.8, 118.5, $data->mapping?->guarantor2->permanent_address);

    //                 $fpdi->Text(30.8, 152.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->full_name);
    //                 $fpdi->Text(42.8, 159.5, $data->customer->last_family_detail_micro->center->fdo->userDetails->nic);
    //                 $fpdi->Text(120.8, 152.5, $data->has_facility_cash_out?->cashRegister->user->userDetails->full_name);
    //                 $fpdi->Text(132.8, 159.5, $data->has_facility_cash_out?->cashRegister->user->userDetails->nic);
    //             }
    //         }
    //         $filename = 'Agreement - (' . $data->facility_code . ').pdf';

    //         header('Content-Type: application/pdf');
    //         header('Content-Disposition: attachment; filename="' . $filename . '"');
    //         ob_clean();
    //         flush();

    //         return $fpdi->Output($filename, 'I');
    //     } catch (\Throwable $th) {
    //         dd($th);
    //     }
    // }
}

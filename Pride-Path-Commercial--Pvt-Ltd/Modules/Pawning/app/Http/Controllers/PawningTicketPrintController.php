<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\GoldPrice;
use Modules\Admin\app\Models\TodayGoldPrice;
use Modules\Pawning\app\Models\PawningLoan;
use setasign\Fpdi\Fpdi;
use Yajra\DataTables\DataTables;

class PawningTicketPrintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PawningLoan::with('customer')->whereIn('loan_status', [1])->orderBy('id', 'DESC')->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        if ($row->is_approved == 1 && $row->loan_status == 1) {
                            $buttons .= ' <a href="/pawning/ticket_print/with_layout/' . $row['id'] . '" target="_blank" class="btn btn-success btn-sm my-1">Print</a>';
                            $buttons .= '<a href="/pawning/ticket_print/without_layout/' . $row['id'] . '" target="_blank"> <button class="btn btn-success btn-sm">without_layout</button></a>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('pawning::print.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    /**
     * Show the form for creating a new resource.
     */

    public function with_layout(Request $Request)
    {

        $filePath = base_path("Modules/Pawning/resources/views/print/Ticket_PDF.pdf");
        $outputFilePath = base_path("Modules/Pawning/resources/views/print/Ticket_PDF_1.pdf");

        $this->fillPDFFile($filePath, $outputFilePath, $Request);

        return response()->file($outputFilePath);
    }

    public function without_layout(Request $Request)
    {
        $filePath = base_path("Modules/Pawning/resources/views/print/empty.pdf");
        $outputFilePath = base_path("Modules/Pawning/resources/views/print/empty_1.pdf");

        $this->fillPDFFile($filePath, $outputFilePath, $Request);

        return response()->file($outputFilePath);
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
        return view('pawning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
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


    public function fillPDFFile($file, $outputFilePath, $Request)
    {
        $loan = PawningLoan::with(
            'customer',
            'articles',
            'articles.conditions',
            'articles.conditions.condition_names',
            'articles.category',
            'articles.sub_category',
            'articles.actual_ct',
            'articles.densimeter_ct',
            'customer.branch',
            'product.periods',
            'product.periods.period_name',
            'period_name'
        )->find($Request->id);

        //dd($loan->interest_amount);

        $today_totalAssertValue = TodayGoldPrice::where('is_active', 1)->first()->price;
        $today_totalMarketValue = GoldPrice::where('is_active', 1)->first()->price;

        $fpdi = new FPDI;

        $count = $fpdi->setSourceFile($file);

        for ($i = 1; $i <= $count; $i++) {

            $template = $fpdi->importPage($i);
            $size = $fpdi->getTemplateSize($template);
            $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
            $fpdi->useTemplate($template);

            $fpdi->SetFont("helvetica", "", 10);
            //            $fpdi->SetTextColor(153,0,153);

            //Date
            $fpdi->Text(25, 54, date_format(date_create($loan->cash_issue_date), "Y-m-d"));

            //Branch
            $fpdi->Text(151, 34.5, $loan->customer->branch->code . ' - ' . $loan->customer->branch->name . ' ' . $loan->customer->branch->contact_no);

            //Loan code
            $fpdi->Text(65, 54, $loan->code);

            //Time
            $fpdi->Text(125, 54, date_format(date_create($loan->cash_issue_date), "H:i:s"));


            //Customer Name
            $fpdi->Text(25, 68, $loan->customer->name_with_initial);

            //Customer Address
            $fpdi->Text(25, 72, $loan->customer->address_one);

            //Customer Telephone
            $fpdi->Text(25, 78, $loan->customer->contact_no_one);

            //Customer NIC
            $fpdi->Text(40, 111.5, $loan->customer->nic);

            //Articles
            $position = "125";
            $gross_Weight = 0;
            $net_Weight = 0;
            $totalMarketValue = 0;
            $totalAssertValue = 0;
            $articale_details = '';
            $qty = 0;
            for ($i = 0; $i < sizeof($loan->articles); $i++) {
                $condition_names = '';
                $qty += $loan->articles[$i]->qty;
                foreach ($loan->articles[$i]->conditions as $condition) {
                    $condition_names .= $condition->condition_names->name . ',';
                }
                $articale_details = $loan->articles[$i]->remark;
                $fpdi->SetFont('helvetica', '', 8); // Set font size to 10
                $fpdi->Text(25, $position, $i + 1 . ".", ',');
                $fpdi->Text(28, $position, $loan->articles[$i]->sub_category->name);
                $fpdi->Text(50, $position, rtrim($condition_names . '   ' . $articale_details, ','));
                $position += 4;
                $fpdi->Text(40, $position, $loan->articles[$i]->qty);
                $fpdi->Text(60, $position, number_format($loan->articles[$i]->gross_Weight, 2));
                $gross_Weight += $loan->articles[$i]->gross_Weight;
                $fpdi->Text(80, $position, number_format($loan->articles[$i]->net_Weight, 2));
                $net_Weight += $loan->articles[$i]->net_Weight;
                // $fpdi->Text(130, $position, $loan->articles[$i]->actual_ct->name);
                // $fpdi->Text(140, $position, $loan->articles[$i]->densimeter_ct->name);
                $fpdi->Text(110, $position, number_format((((($today_totalMarketValue / 24) * $loan->articles[$i]->actual_ct->name) / 8) * $loan->articles[$i]->gross_Weight), 2));
                $totalMarketValue += (((($today_totalMarketValue / 24) * $loan->articles[$i]->actual_ct->name) / 8) * $loan->articles[$i]->gross_Weight);
                $fpdi->Text(140, $position, number_format((((($today_totalAssertValue / 22) * $loan->articles[$i]->actual_ct->name) / 8) * $loan->articles[$i]->gross_Weight), 2));
                $totalAssertValue += (((($today_totalAssertValue / 22) * $loan->articles[$i]->actual_ct->name) / 8) * $loan->articles[$i]->gross_Weight);
                $position += 5;
            }

            $fpdi->Text(40, 178, number_format($qty, 2));
            $fpdi->Text(60, 178, number_format($gross_Weight, 2));
            $fpdi->Text(80, 178, number_format($net_Weight, 2));
            $fpdi->Text(110, 178, number_format($totalMarketValue, 2));
            $fpdi->Text(140, 178, number_format($totalAssertValue, 2));
            $fpdi->SetFont('helvetica', '', 10);
            //Max loan Amount
            // $fpdi->Text(30, 178, number_format($loan->loan_amount, 2));


            //Period
            $fpdi->Text(171, 54, $loan->period_name->month . " Month(s)"); // Updated by Mahendra
            //            $fpdi->Text(171, 54, $loan->product->periods[0]->period_name->month . " Month(s)");
            //Rate
            $interest_amount = 0;
            foreach ($loan->product->periods as $period) {
                if ($period->period_id == $loan->period) {
                    $interest_amount = $period->interest_rate;
                }
            }
            $fpdi->Text(171, 62, $interest_amount); // Updated by salitha
            //            $fpdi->Text(171, 62, $loan->product->periods[0]->interest_rate);

            //Gross Weight
            $fpdi->Text(171, 74, $gross_Weight);

            //Net Weight
            $fpdi->Text(171, 81, $net_Weight);

            //Assert Value
            $fpdi->Text(171, 87, number_format($totalAssertValue, 2));


            //Market Value
            $fpdi->Text(171, 94, number_format($totalMarketValue, 2));

            $fpdi->Text(171, 100, number_format($loan->loan_amount, 2));

            //Kts
            $fpdi->Text(171, 68, '16Kts - 24Kts');

            //Contract Code
            $fpdi->Text(34, 229, $loan->code);
            $fpdi->Text(32, 234, $loan->customer->name_with_initial ?? "");

            $currentDateTime = now();
            //Current Date
            $fpdi->Text(100, 232, $currentDateTime->format('Y-m-d'));
            //Current Time
            $fpdi->Text(165, 232, $currentDateTime->format('H:i:s'));
            //            $fpdi->Text(15, 250, $this->numberTowords($loan->max_loan_amount));

            $fpdi->Text(142, 250, number_format($loan->loan_amount, 2));
        }

        return $fpdi->Output($outputFilePath, 'I');
    }
}

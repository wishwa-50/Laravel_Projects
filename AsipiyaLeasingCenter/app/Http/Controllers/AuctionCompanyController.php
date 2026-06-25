<?php

namespace App\Http\Controllers;

use App\Models\AuctionCompany;
use App\Http\Requests\StoreAuctionCompanyRequest;
use App\Http\Requests\UpdateAuctionCompanyRequest;
use Yajra\DataTables\Utilities\Request;
use App\Services\AccountCenterService;

class AuctionCompanyController extends Controller
{
    protected $accountCenterService;
    protected $loanScheduleService;

    public function __construct(AccountCenterService $accountCenterService, \App\Services\LoanScheduleService $loanScheduleService)
    {
        $this->accountCenterService = $accountCenterService;
        $this->loanScheduleService = $loanScheduleService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $auctions = AuctionCompany::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($auctions)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick=\'editAuctionCompany(' . json_encode($row) . ')\'><i class="bi bi-pencil"></i></button>';
                $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick=\'deleteAuctionCompany(' . $row->id . ')\'><i class="bi bi-trash"></i></button>';
                return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
            })
                ->addColumn('contact_info', function ($row) {
                    $html = '<div><i class="bi bi-telephone-fill me-1 text-muted"></i>' . ($row->contact_no_1 ?: 'N/A') . '</div>';
                    if ($row->contact_no_2) {
                        $html .= '<small class="text-muted"><i class="bi bi-telephone-plus me-1"></i>' . $row->contact_no_2 . '</small>';
                    }
                    return $html;
                })
                ->rawColumns(['action', 'contact_info'])
                ->make(true);
        }
        return view('pages.AuctionCompany.AuctionCompanyCreate');
    }

    public function create()
    {
        return view('pages.AuctionCompany.AuctionCompanyCreate');
    }

    public function store(StoreAuctionCompanyRequest $request)
    {
        AuctionCompany::create($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Auction created successfully.']);
        }

        return redirect()->back()->with('success', 'Auction created successfully.');
    }

    public function update(UpdateAuctionCompanyRequest $request, AuctionCompany $auction_company)
    {
        $auction_company->update($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Auction updated successfully.']);
        }

        return redirect()->back()->with('success', 'Auction updated successfully.');
    }

    public function destroy(AuctionCompany $auction_company)
    {
        $auction_company->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Auction deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Auction deleted successfully.');
    }
}

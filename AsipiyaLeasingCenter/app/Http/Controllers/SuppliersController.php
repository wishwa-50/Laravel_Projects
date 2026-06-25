<?php

namespace App\Http\Controllers;

use App\Models\Suppliers;
use App\Http\Requests\StoreSuppliersRequest;
use App\Http\Requests\UpdateSuppliersRequest;
use App\Models\Route;
use App\Models\Product;
use App\Models\Center;
use App\Models\Customer;
use App\Models\CustomerLoan;
use App\Models\AppSettings;
use App\Services\AccountCenterService;
use App\Services\LoanScheduleService;
use Yajra\DataTables\Utilities\Request;
use App\Models\CustomerDraft;
use Illuminate\Support\Facades\Auth;
class SuppliersController extends Controller
{
    protected $accountCenterService;
    protected $loanScheduleService;

    public function __construct(AccountCenterService $accountCenterService, \App\Services\LoanScheduleService $loanScheduleService)
    {
        $this->accountCenterService = $accountCenterService;
        $this->loanScheduleService = $loanScheduleService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         if ($request->ajax()) {
            $drafts = Suppliers::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($drafts)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick=\'editSupplier(' . json_encode($row) . ')\'><i class="bi bi-pencil"></i></button>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick=\'deleteSupplier(' . $row->id . ')\'><i class="bi bi-trash"></i></button>';
                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->addColumn('coordinates', function ($row) {
                    if ($row->longitude && $row->latitude) {
                        $mapUrl = "https://www.google.com/maps/search/?api=1&query={$row->latitude},{$row->longitude}";
                        return '<div class="d-flex align-items-center gap-2">
                                    <small>' . $row->longitude . ', ' . $row->latitude . '</small>
                                    <a href="' . $mapUrl . '" target="_blank" class="btn btn-xs btn-outline-secondary p-1 rounded-circle" title="View on map">
                                        <i class="bi bi-geo-alt-fill" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>';
                    }
                    return 'N/A';
                })
                ->addColumn('nic_contact', function ($row) {
                    return '<div>NIC: ' . ($row->nic ?: 'N/A') . '</div><small class="text-muted">Tel: ' . ($row->contact_no ?: 'N/A') . '</small>';
                })
                ->rawColumns(['action', 'coordinates', 'nic_contact'])
                ->make(true);
        }
        return view('pages.Customers.CustomerDraft');
    //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        if ($request->ajax()) {
            $drafts = CustomerDraft::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($drafts)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick=\'editDraft(' . json_encode($row) . ')\'><i class="bi bi-pencil"></i></button>';
                $formId = "delete-form-{$row->id}";
                $deleteBtn = '<form id="' . $formId . '" action="' . route('customer-drafts.destroy', $row->id) . '" method="POST" style="display:inline;">' . csrf_field() . method_field('DELETE') . '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="DraftManager.confirmDelete(\'' . $formId . '\')"><i class="bi bi-trash"></i></button></form>';
                return '<div class="d-flex justify-content-center">' . $editBtn . $deleteBtn . '</div>';
            })
                ->addColumn('coordinates', function ($row) {
                if ($row->longitude && $row->latitude) {
                    $mapUrl = "https://www.google.com/maps/search/?api=1&query={$row->latitude},{$row->longitude}";
                    return '<div class="d-flex align-items-center gap-2">
                                    <small>' . $row->longitude . ', ' . $row->latitude . '</small>
                                    <a href="' . $mapUrl . '" target="_blank" class="btn btn-xs btn-outline-secondary p-1 rounded-circle" title="View on map">
                                        <i class="bi bi-geo-alt-fill" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>';
                }
                return 'N/A';
            })
                ->addColumn('nic_contact', function ($row) {
                return '<div>NIC: ' . ($row->nic ?: 'N/A') . '</div><small class="text-muted">Tel: ' . ($row->contact_no ?: 'N/A') . '</small>';
            })
                ->rawColumns(['action', 'coordinates', 'nic_contact'])
                ->make(true);
        }
        return view('pages.Suppliers.SuppliersCreate');
    }

    public function store(StoreSuppliersRequest $request)
    {
        Suppliers::create([
            'name' => $request->name,
            'nic' => $request->nic,
            'address' => $request->address,
            'contact_no' => $request->contact_no,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            // 'created_by' => Auth::id() ?? 0,
            'created_date_time' => now(),
            'updated_date_time' => now(),
            'occupation' => $request->occupation,
            'income' => $request->income,
            'name_in_cheque' => $request->name_in_cheque,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Supplier created successfully.']);
        }

        return redirect()->back()->with('success', 'Suppliers created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Suppliers $suppliers)
    {
    //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Suppliers $suppliers)
    {
    //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSuppliersRequest $request, Suppliers $supplier)
    {
        $supplier->update([
            'name'           => $request->name,
            'nic'            => $request->nic,
            'address'        => $request->address,
            'contact_no'     => $request->contact_no,
            'longitude'      => $request->longitude,
            'latitude'       => $request->latitude,
            'occupation'     => $request->occupation,
            'income'         => $request->income,
            'name_in_cheque' => $request->name_in_cheque,
            'updated_date_time' => now(),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Supplier updated successfully.']);
        }

        return redirect()->back()->with('success', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Suppliers $supplier)
    {
        $supplier->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Supplier deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Supplier deleted successfully.');
    }
}

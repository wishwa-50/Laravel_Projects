<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerDraftRequest;
use App\Http\Requests\UpdateCustomerDraftRequest;
use App\Models\CustomerDraft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerDraftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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
        return view('pages.Customers.CustomerDraft');
    }

    /**
     * Get draft details by NIC.
     */
    public function getDraftByNic($nic)
    {
        $draft = CustomerDraft::where('nic', $nic)->first();
        if ($draft) {
            return response()->json(['success' => true, 'draft' => $draft]);
        }
        return response()->json(['success' => false, 'message' => 'No draft found']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('customer-drafts.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerDraftRequest $request)
    {
        CustomerDraft::create([
            'name' => $request->name,
            'nic' => $request->nic,
            'address' => $request->address,
            'contact_no' => $request->contact_no,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'created_by' => Auth::id() ?? 0,
            'created_date_time' => now(),
            'updated_date_time' => now(),
        ]);

        return redirect()->back()->with('success', 'Customer draft created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerDraft $customerDraft)
    {
        return redirect()->route('customer-drafts.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerDraft $customerDraft)
    {
        return redirect()->route('customer-drafts.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerDraftRequest $request, $id)
    {
        $draft = CustomerDraft::findOrFail($id);
        $draft->update([
            'name' => $request->name,
            'nic' => $request->nic,
            'address' => $request->address,
            'contact_no' => $request->contact_no,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'updated_date_time' => now(),
        ]);

        return redirect()->route('customer-drafts.index')->with('success', 'Customer draft updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $draft = CustomerDraft::findOrFail($id);
        $draft->delete();

        return redirect()->back()->with('success', 'Customer draft deleted successfully.');
    }
}

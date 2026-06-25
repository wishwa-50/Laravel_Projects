<?php

namespace App\Http\Controllers;

use App\Models\ValuationCompany;
use Yajra\DataTables\Utilities\Request;
use Illuminate\Http\Request as IlluminateRequest;

class ValuationCompanyController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $records = ValuationCompany::orderBy('created_at', 'desc');

            return \Yajra\DataTables\Facades\DataTables::of($records)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $editBtn   = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick=\'editVC(' . json_encode($row) . ')\'><i class="bi bi-pencil"></i></button>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick=\'deleteVC(' . $row->id . ')\'><i class="bi bi-trash"></i></button>';
                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->addColumn('contact_info', function ($row) {
                    $html = '<div><i class="bi bi-person me-1 text-muted"></i>' . ($row->contact_person_1_name ?: 'N/A') . '</div>';
                    $html .= '<div class="small text-muted"><i class="bi bi-telephone me-1"></i>' . ($row->contact_person_1_mobile ?: 'N/A') . '</div>';
                    return $html;
                })
                ->rawColumns(['action', 'contact_info'])
                ->make(true);
        }

        return view('pages.ValuationCompany.ValuationCompany');
    }

    public function create()
    {
        return view('pages.ValuationCompany.ValuationCompany');
    }

    public function store(IlluminateRequest $request)
    {
        $validated = $request->validate([
            'company_name'            => 'required|string|max:255',
            'contact_person_1_name'   => 'nullable|string|max:255',
            'contact_person_2_name'   => 'nullable|string|max:255',
            'contact_person_1_mobile' => 'nullable|string|max:20',
            'contact_person_2_mobile' => 'nullable|string|max:20',
            'address'                 => 'nullable|string',
            'note'                    => 'nullable|string',
        ]);

        ValuationCompany::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Valuation company created successfully.']);
        }

        return redirect()->back()->with('success', 'Valuation company created successfully.');
    }

    public function show(ValuationCompany $valuationCompany)
    {
        return response()->json($valuationCompany);
    }

    public function update(IlluminateRequest $request, ValuationCompany $valuationCompany)
    {
        $validated = $request->validate([
            'company_name'            => 'required|string|max:255',
            'contact_person_1_name'   => 'nullable|string|max:255',
            'contact_person_2_name'   => 'nullable|string|max:255',
            'contact_person_1_mobile' => 'nullable|string|max:20',
            'contact_person_2_mobile' => 'nullable|string|max:20',
            'address'                 => 'nullable|string',
            'note'                    => 'nullable|string',
        ]);

        $valuationCompany->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Valuation company updated successfully.']);
        }

        return redirect()->back()->with('success', 'Valuation company updated successfully.');
    }

    public function destroy(ValuationCompany $valuationCompany)
    {
        $valuationCompany->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Valuation company deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Valuation company deleted successfully.');
    }
}

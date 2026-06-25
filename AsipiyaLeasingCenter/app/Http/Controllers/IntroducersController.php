<?php

namespace App\Http\Controllers;

use App\Models\Introducers;
use App\Http\Requests\StoreIntroducersRequest;
use App\Http\Requests\UpdateIntroducersRequest;
use Yajra\DataTables\Utilities\Request;
use Illuminate\Support\Facades\Auth;

class IntroducersController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $records = Introducers::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($records)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick="editIntroducer(' . $rowData . ')"><i class="bi bi-pencil"></i></button>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="deleteIntroducer(' . $row->id . ')"><i class="bi bi-trash"></i></button>';
                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->addColumn('contact_info', function ($row) {
                    $html = '<div><i class="bi bi-telephone me-1 text-muted"></i>' . ($row->primary_contact ?: 'N/A') . '</div>';
                    if ($row->email) {
                        $html .= '<div class="small text-muted"><i class="bi bi-envelope me-1"></i>' . $row->email . '</div>';
                    }
                    return $html;
                })
                ->addColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('type_badge', function ($row) {
                    $color = $row->introducer_type === 'Agency' ? 'primary' : 'info';
                    return '<span class="badge bg-' . $color . '">' . $row->introducer_type . '</span>';
                })
                ->rawColumns(['action', 'contact_info', 'status', 'type_badge'])
                ->make(true);
        }
        return view('pages.Introducers.IntroducersCreate');
    }

    public function create()
    {
        return view('pages.Introducers.IntroducersCreate');
    }

    public function store(StoreIntroducersRequest $request)
    {
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;
        $data['created_by'] = Auth::id() ?? 0;
        Introducers::create($data);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Introducer created successfully.']);
        }

        return redirect()->back()->with('success', 'Introducer created successfully.');
    }

    public function update(UpdateIntroducersRequest $request, Introducers $introducer)
    {
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;
        $introducer->update($data);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Introducer updated successfully.']);
        }

        return redirect()->back()->with('success', 'Introducer updated successfully.');
    }

    public function destroy(Introducers $introducer)
    {
        $introducer->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Introducer deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Introducer deleted successfully.');
    }
}

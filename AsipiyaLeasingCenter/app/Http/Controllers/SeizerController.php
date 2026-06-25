<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AccountCenterService;
use App\Http\Requests\UpdateSeizerRequest;
use App\Http\Requests\StoreSeizerRequest;
use App\Models\Seizer;

class SeizerController extends Controller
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
            $seizers = Seizer::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($seizers)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick="editSeizer(' . $rowData . ')"><i class="bi bi-pencil"></i></button>';
                $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="deleteSeizer(' . $row->id . ')"><i class="bi bi-trash"></i></button>';
                return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
            })
                ->addColumn('contact_info', function ($row) {
                $html = '<div><i class="bi bi-telephone-fill me-1 text-muted"></i>' . ($row->mobile_no ?: 'N/A') . '</div>';
                return $html;
            })
                ->addColumn('type_info', function ($row) {
                $color = $row->seizer_type === 'Company' ? 'primary' : 'info';
                $badge = '<span class="badge bg-' . $color . '">' . $row->seizer_type . '</span>';
                if ($row->seizer_type === 'Company') {
                    $badge .= '<div class="small text-muted mt-1">' . $row->company_name . '</div>';
                } else {
                    $badge .= '<div class="small text-muted mt-1">NIC: ' . $row->NIC . '</div>';
                }
                return $badge;
            })
                ->addColumn('status', function ($row) {
                return $row->status
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
                ->rawColumns(['action', 'contact_info', 'type_info', 'status'])
                ->make(true);
        }
        return view('pages.Seizer.SeizerCreate');
    }

    public function create()
    {
        return view('pages.Seizer.SeizerCreate');
    }

    public function store(StoreSeizerRequest $request)
    {
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;
        Seizer::create($data);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Seizer created successfully.']);
        }

        return redirect()->back()->with('success', 'Seizer created successfully.');
    }

    public function update(UpdateSeizerRequest $request, Seizer $seizer)
    {
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;
        $seizer->update($data);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Seizer updated successfully.']);
        }

        return redirect()->back()->with('success', 'Seizer updated successfully.');
    }

    public function destroy(Seizer $seizer)
    {
        $seizer->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Seizer deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Seizer deleted successfully.');
    }
}

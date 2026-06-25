<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanSkipDueDateRequest;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanSkipDueDate;
use Yajra\DataTables\Facades\DataTables;

class PersonalLoanSkipDueDateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PersonalLoanSkipDueDate::with('facility.customer')->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        //                        if (!empty($data->roles[0]) && $data->roles[0]->id != 1) {
                        if (auth()->user()->can('micro_loan-operation-skip_due_date-create')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show btnView" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-operation-skip_due_date-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        //                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('personalloan::SkipDueDate.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonalLoanSkipDueDateRequest $request)
    {
        DB::beginTransaction();
        try {
            $facility = PersonalLoanFacilityDetails::where('facility_code', $request->facility_code)->first();
            $request->merge([
                'created_by' => auth()->user()->id,
                'created_ip' => $request->ip(),
                'facility_id' => $facility->id,
            ]);
            $skip_due_date = PersonalLoanSkipDueDate::create($request->all());
            if ($skip_due_date) {
                $facility->update(['due_date' => $request->next_due_date]);
            }
            DB::commit();
            if ($skip_due_date) {
                return response()->json(['message' => 'Skip Due Date Saved Successfully', 'status' => true], 200);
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
        return view('personalloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('personalloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PersonalLoanSkipDueDateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $facility = PersonalLoanFacilityDetails::where('facility_code', $request->facility_code)->first();
            $request->merge([
                'updated_by' => auth()->user()->id,
                'updated_ip' => $request->ip(),
                'facility_id' => $facility->id,
            ]);
            $skip_due_date = PersonalLoanSkipDueDate::find($id);
            $skip_due_date->update($request->all());
            if ($skip_due_date) {
                $facility->update(['due_date' => $request->next_due_date]);
            }
            DB::commit();
            if ($skip_due_date) {
                return response()->json(['message' => 'Skip Due Date Update Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function getFacilityDetailsByFacilityCode(Request $request)
    {
        $data = PersonalLoanFacilityDetails::with('customer')->where('facility_code', $request->code)->first();
        if ($data) {
            return $data;
        } else {
            return response()->json(['message' => 'Facility code not found ...!', 'status' => false], 500);
        }
    }
}

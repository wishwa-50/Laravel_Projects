<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\EmployeeAddressRequest;
use Modules\Hr\app\Models\EmployeeAddress;

class EmployeeAddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return EmployeeAddress::with('employee')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hr::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeAddressRequest $request)
    {
        DB::beginTransaction();
        try {
            $address = EmployeeAddress::create($request->validated());
            $address_name = $request->residential_address_1 . ' ' . $request->residential_address_2 . ' ' . $request->residential_address_3;
            if ($address->employee->isUser) {
                $user = $address->employee->user;
                $user->update(['address' => $address_name]);
            }
            DB::commit();
            return response()->json($address, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('hr::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('hr::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeAddressRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $address = EmployeeAddress::where('employee_id', $id)->first();
            if (!$address) {
                if ($request->permenent_address_1) {
                    $data = $request->all();
                    $data['created_by'] = Auth::id();
                    $address = EmployeeAddress::create($data);
                }
            } else {
                $address->update($request->validated());
            }
            $address_name = $request->residential_address_1 . ' ' . $request->residential_address_2 . ' ' . $request->residential_address_3;
            if ($address->employee->isUser) {
                $user = $address->employee->user;
                $user->update(['address' => $address_name]);
            }
            DB::commit();
            return response()->json($address, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}

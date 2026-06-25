<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Hr\app\Http\Requests\EmployeeDocumentRequest;
use Modules\Hr\app\Models\EmployeeDocument;

class EmployeeDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return EmployeeDocument::with('employee')->get();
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
    public function store(EmployeeDocumentRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = Arr::except($request->validated(), ['file_name']);
            $data['created_by'] = Auth::id();
            if ($request->has('file')) {
                $originalName = $request->file_name;
                $base64File = $request->file;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/employee/document/' . $filename;
                Storage::put($path, $decodedFile);
                $data['file'] = $path;
            }
            $document = EmployeeDocument::create($data);
            DB::commit();
            return response()->json($document, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(EmployeeDocument $document)
    {
        try {
            $data = [
                'employee_id' => $document->employee_id,
                'file_type_id' => $document->file_type_id,
                'file' => Storage::url($document->file),
            ];

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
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
    public function update(EmployeeDocumentRequest $request, EmployeeDocument $document)
    {
        DB::beginTransaction();
        try {
            $data = Arr::except($request->validated(), ['file_name']);
            $data['created_by'] = Auth::id();
            if ($request->has('file')) {
                $originalName = $request->file_name;
                $base64File = $request->file;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/employee/document/' . $filename;
                Storage::put($path, $decodedFile);
                $data['file'] = $path;
            }
            $document->update($data);

            DB::commit();
            return response()->json($document, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeDocument $document)
    {
        try {
            $document->update(['deleted_by' => Auth::id()]);
            $document->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employee_document($employee_id)
    {
        try {
            $employee_documents = EmployeeDocument::where('employee_id', $employee_id)->get();
            $data = [];
            foreach ($employee_documents as $key => $employee_document) {
                $data[] = [
                    'id' => $employee_document->id,
                    'employee_id' => $employee_document->employee_id,
                    'file_type_id' => $employee_document->file_type_id,
                    'file_type' => $employee_document->file_type->name,
                    'path' => Storage::url($employee_document->file),
                ];
            }

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}

<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\FinanceNoteRequest;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\Finance\app\Models\FinanceNote;
use Yajra\DataTables\DataTables;

class FinanceNoteController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-finance-notes-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-finance-notes-view|admin-finance-notes-update|admin-finance-notes-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-finance-notes-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-finance-notes-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceNote::with('note_gls');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-finance-notes-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show btnView m-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-finance-notes-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-finance-notes-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete m-1" onclick="handleDelete(\'' . route('admin.notes.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $glCategories = FinanceCategory::whereHas('sub_category', fn($q) => $q->whereNotIn('main_category_id', [6, 7]))->get();
            return view('admin::finance.notes', compact('glCategories'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FinanceNoteRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['status'] = 'active';
            $data['created_by'] = auth()->user()->id;
            $note = FinanceNote::create($data);
            foreach ($request->category_id as $key => $value) {
                $note->note_gls()->create([
                    'note_id' => $note->id,
                    'category_id' => $value,
                ]);
            }
            DB::commit();
            return response()->json(['message' => 'Finance Notes Created Successfully ', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FinanceNoteRequest $request, FinanceNote $note): JsonResponse
    {
        DB::beginTransaction();
        try {
            $note->update($request->all());
            if ($request->category_id) {
                $note->note_gls()->delete();
                foreach ($request->category_id as $key => $value) {
                    $note->note_gls()->create([
                        'note_id' => $note->id,
                        'category_id' => $value,
                    ]);
                }
            }
            DB::commit();
            return response()->json(['message' => 'Finance Notes Updated Successfully ', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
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

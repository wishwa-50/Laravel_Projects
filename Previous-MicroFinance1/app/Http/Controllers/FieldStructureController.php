<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Product; // Noticed Product was used in index but not imported
use Exception;
use Illuminate\Http\Request;

class FieldStructureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Product::with(['product_has_items', 'additional_charges'])->latest();

                return \Yajra\DataTables\Facades\DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('product_name', function ($row) {
                        return '<span class="fw-bold">' . $row->product_name . '</span>';
                    })
                    ->editColumn('interest_method', function ($row) {
                        return ucwords(str_replace('_', ' ', $row->interest_method));
                    })
                    ->editColumn('loan_period_type', function ($row) {
                        return ucwords(str_replace('_', ' ', $row->loan_period_type));
                    })
                    ->addColumn('items_list', function ($row) {
                        if ($row->product_has_items->isEmpty()) return '<span class="text-muted">No Items</span>';
                        $items = $row->product_has_items->take(2)->map(function ($item) {
                            return '<span class="fw-bold">' . $item->product_item_name . '</span>';
                        })->implode(', ');

                        $count = $row->product_has_items->count();
                        if ($count > 2) $items .= '... (+' . ($count - 2) . ')';
                        return '<small>' . $items . '</small>';
                    })
                    ->addColumn('charges_list', function ($row) {
                        if ($row->additional_charges->isEmpty()) return '<span class="text-muted">No Charges</span>';
                        $charges = $row->additional_charges->take(2)->map(function ($c) {
                            $type = $c->value_type === 'Percentage' ? '(%)' : '(Fixed)';
                            return '<span class="fw-bold">' . $c->description . '</span>: <span class="fw-bold">' . number_format($c->value, 2) . '</span> <span class="text-muted small" style="font-size: 1.00em;">' . $type . '</span>';
                        })->implode('<br>');

                        $count = $row->additional_charges->count();
                        if ($count > 2) $charges .= '<br><small class="text-primary">+' . ($count - 2) . ' more</small>';
                        return '<small>' . $charges . '</small>';
                    })
                    ->addColumn('action', function ($row) {
                        $viewBtn = '<a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill me-1 js-view-product" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="View Details"><i class="bi bi-eye"></i> View</a>';
                        $editBtn = '<a href="' . route('product.edit', $row->id) . '" class="btn btn-success btn-sm rounded-pill me-1" data-bs-toggle="tooltip" title="Edit Product"><i class="bi bi-pencil-square"></i> Edit</a>';
                        $deleteBtn = '<a href="' . route('product.destroy', $row->id) . '" class="btn btn-danger btn-sm rounded-pill js-delete-trigger" data-url="' . route('product.destroy', $row->id) . '" data-bs-toggle="tooltip" title="Delete Product"><i class="bi bi-trash"></i></a>';
                        return '<div class="d-flex justify-content-end">' . $viewBtn . $editBtn . $deleteBtn . '</div>';
                    })
                    ->addColumn('status', function ($row) {
                        $checked = $row->status == 'active' ? 'checked' : '';
                        return '<div class="form-check form-switch d-flex justify-content-center" data-bs-toggle="tooltip" title="Change Status">
                                    <input class="form-check-input status-toggle" type="checkbox" data-id="' . $row->id . '" ' . $checked . '>
                                </div>';
                    })
                    ->rawColumns(['product_name', 'items_list', 'charges_list', 'action', 'status'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        $routes = Route::all();
        return view('pages.FieldStructure.FieldStructure', compact('routes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function getRouteDetails($id)
    {
        try {
            $route = Route::with(['centers' => function($query) {
                $query->withCount('groups')->with(['customer']);
            }])->findOrFail($id);
            
            $routeData['officer'] = $route->officer;
            $routeData['centers'] = $route->centers;
    
            return response()->json([
                'success' => true,
                'route' => $route
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found: ' . $e->getMessage()
            ], 404);
        }
    }

    public function updateRouteOfficer(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id_route',
            'officer_id' => 'required'
        ]);

        try {
            $route = Route::findOrFail($request->route_id);
            $route->id_officer = $request->officer_id;
            $route->save();

            return response()->json([
                'success' => true,
                'message' => 'Officer assigned successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign officer: ' . $e->getMessage()
            ], 500);
        }
    }
}

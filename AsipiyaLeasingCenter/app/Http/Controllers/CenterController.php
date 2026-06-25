<?php

namespace App\Http\Controllers;

use App\Models\Center;
use Illuminate\Http\Request;
use App\Http\Requests\CenterRequest;

class CenterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $id) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(CenterRequest $request)
    {
        try {

            $validated = $request->validated();
            // $validated['branch_id'] = session('branch_id'); // Ensure branch_id is set

            // Check existence if needed, or rely on Request validation if updated
            // Here mimicking RouteController's simple create

            $center = Center::create($validated);

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'create',
                'entity_type' => 'center',
                'entity_id' => $center->id,
                'entity_name' => $center->center_name,
                'details' => $validated,
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($center)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'create',
                    'entity_name' => $center->center_name,
                    'details' => $validated,
                    'ip_address' => request()->ip()
                ])
                ->log('Center Created');

            return response()->json(['success' => true, 'message' => 'Center added successfully!', 'id' => $center->id], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $route = tableWithBranch('route')->get();
        return view('pages.CreateCenter', compact('route'));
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
    public function update(CenterRequest $request)
    {
        try {
            $validated = $request->validated();

            // Find by id (assuming 'center_id' is passed in request, or use implicit binding if route param)
            // Request has 'center_id'
            $center = Center::find($request->center_id);

            if (!$center) {
                return response()->json(['success' => false, 'message' => 'Center not found.'], 404);
            }

            $center->update($validated);

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'update',
                'entity_type' => 'center',
                'entity_id' => $center->id,
                'entity_name' => $center->center_name,
                'details' => $validated,
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($center)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'update',
                    'entity_name' => $center->center_name,
                    'details' => $validated,
                    'ip_address' => request()->ip()
                ])
                ->log('Center Updated');

            return response()->json(['success' => true, 'message' => 'Center updated successfully!'], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {}


    public function center_collection(Request $request) {}




    public function CenterWiseCollectionSummary(Request $request) {}



    public function root_wise(Request $request) {}



    /**
     * Get branch hierarchy data for dropdown
     */
    public function getBranchHierarchy($branchId) {}




    public function getGroupsByCenter($centerId) {}
}

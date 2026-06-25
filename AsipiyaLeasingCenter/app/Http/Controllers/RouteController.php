<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Route;
use App\Http\Requests\RouteRequest;
use Exception;

class RouteController extends Controller
{
    protected $accountCenterService;

    public function __construct(\App\Services\AccountCenterService $accountCenterService)
    {
        $this->accountCenterService = $accountCenterService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    //! function written for mvc
    public function store(RouteRequest $request)
    {
        $validated = $request->validated();

        // Add branch_id which is not in the form
        $validated['branch_id'] = session('branch_id');
        $branchId = session('branch_id');
        $companyData = user_data('company');
        $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;

        // Handle legacy id_officer if present (e.g. from API or old form)
        // If officers array is not present but id_officer is, wrap it
        if (!isset($validated['officers']) && isset($validated['id_officer'])) {
            $validated['officers'] = [$validated['id_officer']];
        }

        // 1. Check Approval Process
        $approvalCheck = $this->accountCenterService->checkApprovalProcess(
            $companyId,
            "ROUTE CREATE",
            "microfinance"
        );

        $needsApproval = false;

        if (isset($approvalCheck['success']) && $approvalCheck['success'] && !empty($approvalCheck['approvalProcess'])) {
            $needsApproval = true;
        }

        if ($needsApproval) {
            // APPROVAL FLOW
            $approvalPayload = [
                'companyId' => $companyId,
                'branchId' => $branchId,
                'productId' => null, // No product for Route
                'productItemId' => null,
                'approvalName' => 'ROUTE CREATE',
                'description' => "Route Creation: " . $validated['route_name'],
                'userId' => user_data('idUser'),
                'userName' => user_data('full_name') ?? 'System',
                'userType' => 'User',
                'source' => 'subsystem',
                'asipiyaSoftware' => 'microfinance',
                'data' => $validated, // Pass all validated data for callback reconstruction
                'currentStepId' => $approvalCheck['approvalProcess'][0]['step_id'] ?? 0,
                'nextStepId' => $approvalCheck['approvalProcess'][0]['next_step_id'] ?? 0,
                'approvalProcessId' => $approvalCheck['approvalProcess'][0]['approval_process_id'] ?? 0,
            ];

            $response = $this->accountCenterService->submitApprovalRequest($approvalPayload);

            if (isset($response['success']) && $response['success']) {
                return response()->json([
                    'success' => true,
                    'requiresApproval' => true,
                    'message' => 'Route creation pending approval.',
                    'data' => $response
                ]);
            } else {
                throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
            }
        } else {
            // DIRECT FLOW
            $route = Route::create($validated);

            // Attach officers
            if (isset($validated['officers']) && is_array($validated['officers'])) {
                foreach ($validated['officers'] as $officerId) {
                    \App\Models\RouteHasOfficer::create([
                        'route_id' => $route->id,
                        'officer_id' => $officerId,
                        'started_at' => now(),
                    ]);
                }
            }

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name') ?? 'System',
                'branch_id' => session('branch_id'),
                'action' => 'create',
                'entity_type' => 'route',
                'entity_id' => $route->id,
                'entity_name' => $route->route_name,
                'details' => $validated,
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($route)
                ->withProperties([
                    'branch_id' => session('branch_id'),
                    'action' => 'create',
                    'entity_name' => $route->route_name,
                    'details' => $validated,
                    'ip_address' => request()->ip()
                ])
                ->log('Route Created');

            return response()->json(['success' => true, 'message' => 'Route added successfully!'], 200);
        }
    }


    /**
     * Callback from Account Center after Approval
     * POST /api/route/create-from-approval
     */
    public function createFromApproval(Request $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->input('data'); // The original $validated data we sent

            if (!$data) {
                throw new \Exception('No data payload found in callback');
            }

            // Create Route
            $route = Route::create($data);

            // Attach officers
            if (isset($data['officers']) && is_array($data['officers'])) {
                foreach ($data['officers'] as $officerId) {
                    \App\Models\RouteHasOfficer::create([
                        'route_id' => $route->id,
                        'officer_id' => $officerId,
                        'started_at' => now(),
                    ]);
                }
            }

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => $data['user_id'] ?? 0, // Should be passed in data if needed, or default system
                'user_name' => 'System (Approval Callback)',
                'branch_id' => $data['branch_id'] ?? 0,
                'action' => 'create',
                'entity_type' => 'route',
                'entity_id' => $route->id,
                'entity_name' => $route->route_name,
                'details' => $data,
                'ip_address' => request()->ip()
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Route created successfully from approval'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Route Create From Approval Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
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
    //! function written for mvc
    public function update(RouteRequest $request)
    {
        $validated = $request->validated();
        $branchId = session('branch_id');
        $companyData = user_data('company');
        $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;

        $route = Route::find($validated['id']);

        if (!$route) {
            return response()->json(['message' => 'Route not found.'], 404);
        }

        // 1. Check Approval Process
        $approvalCheck = $this->accountCenterService->checkApprovalProcess(
            $companyId,
            "ROUTE UPDATE",
            "microfinance"
        );

        $needsApproval = false;

        if (isset($approvalCheck['success']) && $approvalCheck['success'] && !empty($approvalCheck['approvalProcess'])) {
            $needsApproval = true;
        }

        if ($needsApproval) {
            // APPROVAL FLOW
            $approvalPayload = [
                'companyId' => $companyId,
                'branchId' => $branchId,
                'productId' => null,
                'productItemId' => null,
                'approvalName' => 'ROUTE UPDATE',
                'description' => "Route Update: " . $validated['route_name'],
                'userId' => user_data('idUser'),
                'userName' => user_data('full_name') ?? 'System',
                'userType' => 'User',
                'source' => 'subsystem',
                'asipiyaSoftware' => 'microfinance',
                'data' => $validated, // Pass all validated data
                'currentStepId' => $approvalCheck['approvalProcess'][0]['step_id'] ?? 0,
                'nextStepId' => $approvalCheck['approvalProcess'][0]['next_step_id'] ?? 0,
                'approvalProcessId' => $approvalCheck['approvalProcess'][0]['approval_process_id'] ?? 0,
            ];

            $response = $this->accountCenterService->submitApprovalRequest($approvalPayload);

            if (isset($response['success']) && $response['success']) {
                return response()->json([
                    'success' => true,
                    'requiresApproval' => true,
                    'message' => 'Route update pending approval.',
                    'data' => $response
                ]);
            } else {
                throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
            }
        } else {
            // DIRECT FLOW
            $route->update($validated);

            // Sync Officers
            // Handle legacy id_officer fallback if needed
            if (!isset($validated['officers']) && isset($validated['id_officer'])) {
                $validated['officers'] = [$validated['id_officer']];
            }

            if (array_key_exists('officers', $validated)) {
                $newOfficerIds = $validated['officers'] ?? [];

                // Delete mappings not in new list
                \App\Models\RouteHasOfficer::where('route_id', $route->id)
                    ->whereNotIn('officer_id', $newOfficerIds)
                    ->delete();

                // Add new ones
                foreach ($newOfficerIds as $officerId) {
                    $exists = \App\Models\RouteHasOfficer::where('route_id', $route->id)
                        ->where('officer_id', $officerId)
                        ->exists();

                    if (!$exists) {
                        \App\Models\RouteHasOfficer::create([
                            'route_id' => $route->id,
                            'officer_id' => $officerId,
                            'started_at' => now(),
                        ]);
                    }
                }
            }

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name') ?? 'System',
                'branch_id' => session('branch_id'),
                'action' => 'update',
                'entity_type' => 'route',
                'entity_id' => $route->id,
                'entity_name' => $route->route_name,
                'details' => $validated,
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($route)
                ->withProperties([
                    'branch_id' => session('branch_id'),
                    'action' => 'update',
                    'entity_name' => $route->route_name,
                    'details' => $validated,
                    'ip_address' => request()->ip()
                ])
                ->log('Route Updated');

            return response()->json(['success' => true, 'message' => 'Route updated successfully!', 'id' => $route->id], 200);
        }
    }


    /**
     * Callback from Account Center after Approval (Update)
     * POST /api/route/update-from-approval
     */
    public function updateFromApproval(Request $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->input('data');

            if (!$data) {
                throw new \Exception('No data payload found in callback');
            }

            $route = Route::find($data['id']);
            if (!$route) {
                throw new \Exception('Route not found for update');
            }

            $route->update($data);

            // Sync Officers
            if (!isset($data['officers']) && isset($data['id_officer'])) {
                $data['officers'] = [$data['id_officer']];
            }

            if (array_key_exists('officers', $data)) {
                $newOfficerIds = $data['officers'] ?? [];

                // Delete mappings not in new list
                \App\Models\RouteHasOfficer::where('route_id', $route->id)
                    ->whereNotIn('officer_id', $newOfficerIds)
                    ->delete();

                // Add new ones
                foreach ($newOfficerIds as $officerId) {
                    $exists = \App\Models\RouteHasOfficer::where('route_id', $route->id)
                        ->where('officer_id', $officerId)
                        ->exists();

                    if (!$exists) {
                        \App\Models\RouteHasOfficer::create([
                            'route_id' => $route->id,
                            'officer_id' => $officerId,
                            'started_at' => now(),
                        ]);
                    }
                }
            }

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => $data['user_id'] ?? 0,
                'user_name' => 'System (Approval Callback)',
                'branch_id' => $data['branch_id'] ?? 0,
                'action' => 'update',
                'entity_type' => 'route',
                'entity_id' => $route->id,
                'entity_name' => $route->route_name,
                'details' => $data,
                'ip_address' => request()->ip()
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Route updated successfully from approval'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Route Update From Approval Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {}

    //! function written for mvc
    public function getRouteDetails($id)
    {
        try {
            $route = Route::with(['centers' => function ($query) {
                $query->withCount(['groups', 'members', 'activeLoans'])->with(['customer']);
            }])->findOrFail($id);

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
}

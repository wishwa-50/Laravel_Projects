<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\Route;
use App\Models\Product; // Noticed Product was used in index but not imported
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FieldStructureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $routes = Route::where('branch_id', session('branch_id'))->get();

        $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
            $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
            return $json ? json_decode($json, true) : [];
        });

        $settings = \App\Models\AppSettings::first();
        $routeLabel =Str::headline($settings->route_label ?? 'Route');
        $collectionType = $settings->collection_type ?? 'fixed';

        // Build allowed days from settings
        $dayMap = [
            'monday' => 'collection_status_monday',
            'tuesday' => 'collection_status_tuesday',
            'wednesday' => 'collection_status_wednesday',
            'thursday' => 'collection_status_thursday',
            'friday' => 'collection_status_friday',
            'saturday' => 'collection_status_saturday',
            'sunday' => 'collection_status_sunday',
        ];
        $allowedDays = [];
        foreach ($dayMap as $day => $col) {
            if ($settings && $settings->$col) {
                $allowedDays[] = $day;
            }
        }

        $allowedCycleDays = $settings->allowed_cycle_days ?? [];

        return view('pages.FieldStructure.FieldStructure', compact('routes', 'provinces', 'routeLabel', 'collectionType', 'allowedDays', 'allowedCycleDays'));
    }

    public function getRoutesDataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Route::where('branch_id', session('branch_id'))->latest();

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('route_name', function ($row) {
                    return '<span class="fs-route-name"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg> ' . $row->route_name . '</span>';
                })
                ->addColumn('route_code', function ($row) {
                    return '<span class="fs-code-badge">' . ($row->route_code ?? '-') . '</span>';
                })
                ->addColumn('collection_date', function ($row) {
                    return '<span class="fs-date-text">' . ($row->collection_date ? ucfirst($row->collection_date) : '-') . '</span>';
                })
                ->editColumn('collection_type', function ($row) {
                    $type = strtolower($row->collection_type ?? 'standard');
                    $badgeClass = 'fs-badge-standard';
                    if ($type == 'customizable') $badgeClass = 'fs-badge-customizable';
                    if ($type == 'express') $badgeClass = 'fs-badge-express';
                    if ($type == 'regional') $badgeClass = 'fs-badge-regional';
                    return '<span class="fs-badge ' . $badgeClass . '">' . ucfirst($row->collection_type ?? 'Standard') . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<button class="fs-icon-btn js-edit-route" data-id="' . $row->id . '" title="Edit Route"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>';
                    $selectBtn = '<button class="fs-select-btn fs-select-btn-solid js-select-route" data-id="' . $row->id . '">Select</button>';
                    return '<div class="fs-actions-cell">' . $editBtn . $selectBtn . '</div>';
                })
                ->rawColumns(['route_name', 'route_code', 'collection_date', 'collection_type', 'action'])
                ->make(true);
        }
    }

    public function getCentersDataTable(Request $request)
    {
        if ($request->ajax()) {
            $routeId = $request->route_id;
            $data = Center::withCount(['groups', 'members', 'activeLoans'])
                ->with(['customer'])
                ->where('route_id', $routeId)
                ->latest();

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('center_name', function ($row) {
                    return '<span class="fw-bold text-dark">' . $row->center_name . '</span>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y') : '-';
                })
                ->addColumn('in_charge', function ($row) {
                    return ($row->customer && $row->customer->first_name) ? $row->customer->first_name . ' ' . ($row->customer->last_name || '') : '-';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<button class="btn-action-sm btn-edit-success me-1 js-edit-center" data-id="' . $row->id . '" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $selectBtn = '<button class="btn-select-soft js-select-center" data-id="' . $row->id . '">Select</button>';
                    return '<div class="d-flex justify-content-end align-items-center">' . $editBtn . $selectBtn . '</div>';
                })
                ->rawColumns(['center_name', 'action'])
                ->make(true);
        }
    }

    public function getGroupsDataTable(Request $request)
    {
        if ($request->ajax()) {
            $centerId = $request->center_id;
            $data = \App\Models\Group::withCount(['groupCustomers as members'])
                ->where('center_id', $centerId)
                ->latest();

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('group_code', function ($row) {
                    return '<span class="badge bg-light text-dark border px-3 py-2">' . $row->group_code . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<button class="btn-action-sm btn-edit-success me-1 js-edit-group" data-id="' . $row->id . '" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $selectBtn = '<button class="btn-select-soft js-select-group" data-id="' . $row->id . '">Select</button>';
                    return '<div class="d-flex justify-content-end align-items-center">' . $editBtn . $selectBtn . '</div>';
                })
                ->rawColumns(['group_code', 'action'])
                ->make(true);
        }
    }

    public function getMembersDataTable(Request $request)
    {
        if ($request->ajax()) {
            $groupId = $request->group_id;
            // Assuming customer relationship or join
            $data = \App\Models\Customer::whereHas('group_has_customers', function ($q) use ($groupId) {
                $q->where('group_id', $groupId);
            })->latest();

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('full_name', function ($row) {
                    $name = $row->first_name . ' ' . $row->last_name;
                    return '<div class="d-flex align-items-center">
                                <div class="avatar-soft bg-primary-subtle text-primary me-3">' . substr($row->first_name, 0, 1) . '</div>
                                <div class="fw-bold text-dark">' . $name . '</div>
                            </div>';
                })
                ->addColumn('loan_amount', function ($row) {
                    // Placeholder for actual loan amount logic if available
                    return '<span class="fw-bold">LKR 0.00</span>';
                })
                ->addColumn('outstanding', function ($row) {
                    return '<span class="text-danger fw-bold">LKR 0.00</span>';
                })
                ->editColumn('status', function ($row) {
                    $color = $row->status == 'active' ? 'success' : 'warning';
                    return '<span class="badge bg-' . $color . '-subtle text-' . $color . ' px-3 py-1 rounded-pill">' . ucfirst($row->status) . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $viewBtn = '<button class="btn-select-soft js-select-center" data-id="' . $row->id . '">Select</button>';
                    return '<div class="d-flex justify-content-end align-items-center">' . $viewBtn . '</div>';
                })
                ->rawColumns(['full_name', 'loan_amount', 'outstanding', 'status', 'action'])
                ->make(true);
        }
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


    public function updateRouteOfficer(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'officer_id' => 'required'
        ]);

        try {
            // Check if already assigned
            $exists = \App\Models\RouteHasOfficer::where('route_id', $request->route_id)
                ->where('officer_id', $request->officer_id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Officer is already assigned to this route.'
                ], 422);
            }

            \App\Models\RouteHasOfficer::create([
                'route_id' => $request->route_id,
                'officer_id' => $request->officer_id,
                'started_at' => now(),
            ]);

            $route = Route::find($request->route_id);
            $routeName = $route ? $route->route_name : 'Unknown Route';

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'assign_officer',
                'entity_type' => 'route',
                'entity_id' => $request->route_id,
                'entity_name' => $routeName,
                'details' => ['officer_id' => $request->officer_id],
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'assign_officer',
                    'entity_name' => 'Route: ' . $routeName,
                    'details' => ['officer_id' => $request->officer_id],
                    'ip_address' => request()->ip()
                ])
                ->log('Officer Assigned to Route');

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

    public function removeRouteOfficer(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'officer_id' => 'required'
        ]);

        try {
            \App\Models\RouteHasOfficer::where('route_id', $request->route_id)
                ->where('officer_id', $request->officer_id)
                ->delete();

            $route = Route::find($request->route_id);
            $routeName = $route ? $route->route_name : 'Unknown Route';

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'remove_officer',
                'entity_type' => 'route',
                'entity_id' => $request->route_id,
                'entity_name' => $routeName,
                'details' => ['officer_id' => $request->officer_id],
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'remove_officer',
                    'entity_name' => 'Route: ' . $routeName,
                    'details' => ['officer_id' => $request->officer_id],
                    'ip_address' => request()->ip()
                ])
                ->log('Officer Removed from Route');

            return response()->json([
                'success' => true,
                'message' => 'Officer removed successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove officer: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateCenterOfficer(Request $request)
    {
        $request->validate([
            'center_id' => 'required|exists:centers,id',
            'officer_id' => 'required'
        ]);

        try {
            $center = Center::findOrFail($request->center_id);
            $center->id_officer = $request->officer_id;
            $center->save();

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'assign_officer',
                'entity_type' => 'center',
                'entity_id' => $center->id,
                'entity_name' => $center->center_name,
                'details' => ['officer_id' => $request->officer_id],
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($center)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'assign_officer',
                    'entity_name' => $center->center_name,
                    'details' => ['officer_id' => $request->officer_id],
                    'ip_address' => request()->ip()
                ])
                ->log('Officer Assigned to Center');

            return response()->json([
                'success' => true,
                'message' => 'Officer assigned to Center successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign officer: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeCenterOfficer(Request $request)
    {
        $request->validate([
            'center_id' => 'required|exists:centers,id',
        ]);

        try {
            $center = Center::findOrFail($request->center_id);
            $oldOfficerId = $center->id_officer;
            $center->id_officer = null;
            $center->save();

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'remove_officer',
                'entity_type' => 'center',
                'entity_id' => $center->id,
                'entity_name' => $center->center_name,
                'details' => ['officer_id' => $oldOfficerId],
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($center)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'remove_officer',
                    'entity_name' => $center->center_name,
                    'details' => ['officer_id' => $oldOfficerId],
                    'ip_address' => request()->ip()
                ])
                ->log('Officer Removed from Center');

            return response()->json([
                'success' => true,
                'message' => 'Officer removed from Center successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove officer: ' . $e->getMessage()
            ], 500);
        }
    }


    public function getBranchCreditOfficers(Request $request, $branchId)
    {
        try {
            $token = session('auth_token');
            $baseUrl = rtrim(env('ACCOUNT_CENTER_BACKEND_URL'), '/');

            if (!$baseUrl) {
                Log::warning("[FieldStructure] ACCOUNT_CENTER_BACKEND_URL not set in .env");
                return response()->json([
                    'status' => false,
                    'creditOfficers' => [],
                    'message' => 'Backend URL not configured'
                ], 200);
            }

            $response = Http::timeout(10)
                ->withHeaders(['Authorization' => 'Bearer ' . $token])
                ->get($baseUrl . "/api/microfinance/send-credit-officer-data-by-branch-id/{$branchId}");

            if ($response->failed()) {
                Log::error("[FieldStructure] API Error: " . $response->status() . " - " . $response->body());
                return response()->json([
                    'status' => false,
                    'creditOfficers' => [],
                    'message' => 'API Error: ' . ($response->json('message') ?? 'Unknown error')
                ], 200);
            }

            $data = $response->json();
            $officers = isset($data['creditOfficers']) ? $data['creditOfficers'] : [];

            // Filter out excluded IDs if provided
            $excludeIds = $request->input('exclude');
            if ($excludeIds) {
                if (is_string($excludeIds)) {
                    $excludeIds = explode(',', $excludeIds);
                }

                if (is_array($excludeIds)) {
                    $officers = array_filter($officers, function ($officer) use ($excludeIds) {
                        return !in_array($officer['idUser'], $excludeIds);
                    });
                    // Reset array keys after filtering
                    $officers = array_values($officers);
                }
            }

            return response()->json([
                'status' => true,
                'creditOfficers' => $officers
            ]);
        } catch (\Exception $e) {
            Log::error("[FieldStructure] Failed to fetch officers: " . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch officers: ' . $e->getMessage(),
                'creditOfficers' => []
            ], 200);
        }
    }

    public function getActivityLogs(Request $request)
    {
        if ($request->ajax()) {
            // Reverted to fetch from FieldStructureActivity as requested
            $data = \App\Models\FieldStructureActivity::where('branch_id', session('branch_id'))
                ->latest()
                ->get();

            // Fetch system users for resolving names
            $accountCenterService = new \App\Services\AccountCenterService();
            $systemUsers = $accountCenterService->getSystemUsers() ?? [];
            $userMap = collect($systemUsers)->keyBy('idUser');

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('user_name', function ($row) {
                    return $row->user_name ?? 'System';
                })
                ->editColumn('action', function ($row) {
                    return ucwords(str_replace('_', ' ', $row->action));
                })
                ->editColumn('entity_type', function ($row) {
                    return ucfirst($row->entity_type);
                })
                ->editColumn('entity_name', function ($row) {
                    return $row->entity_name ?? '-';
                })
                ->editColumn('details', function ($row) use ($userMap) {
                    $details = $row->details;
                    if (is_string($details)) {
                        $details = json_decode($details, true);
                    }
                    if (!is_array($details) || empty($details)) {
                        return '-';
                    }

                    $formattedDetails = [];
                    foreach ($details as $key => $value) {
                        // Skip common technical fields
                        if (in_array($key, ['_method', '_token', 'id', 'branch_id'])) continue;

                        $label = ucwords(str_replace('_', ' ', $key));

                        // Skip empty strings to prevent showing "Leader Id: -" or "Group Id: -"
                        if ($value === '' || $value === null) {
                            continue;
                        }

                        if (is_array($value) || is_object($value)) {
                            // If value is still an array/object, try to encode it or flatten
                            $value = implode(', ', (array)$value);
                        }

                        // Resolve Officer IDs
                        if (in_array($key, ['officer_id', 'id_officer', 'officers']) && !empty($value)) {
                            $officers = is_string($value) && strpos($value, ',') !== false ? explode(',', $value) : [$value];
                            $names = [];
                            foreach ($officers as $offId) {
                                $offId = trim($offId);
                                if (isset($userMap[$offId])) {
                                    $u = $userMap[$offId];
                                    $names[] = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''));
                                } else {
                                    $names[] = $offId;
                                }
                            }
                            $value = implode(', ', $names);
                        }

                        // Resolve Customer IDs
                        if (in_array($key, ['leader_id', 'center_in_charge_customer_id', 'customer_id']) && !empty($value)) {
                            $customer = \App\Models\Customer::find($value);
                            if ($customer) {
                                $value = trim($customer->first_name . ' ' . $customer->last_name . ' (' . $customer->nic . ')');
                                $label = ucwords(str_replace('_id', '', $key)) . ' Name'; // Adjust label
                            }
                        }

                        // Resolve Route IDs
                        if ($key === 'route_id' && !empty($value)) {
                            $route = \App\Models\Route::find($value);
                            if ($route) {
                                $value = trim($route->route_name);
                                $label = 'Route Name';
                            }
                        }

                        // Resolve Center IDs
                        if ($key === 'center_id' && !empty($value)) {
                            $center = \App\Models\Center::find($value);
                            if ($center) {
                                $value = trim($center->center_name);
                                $label = 'Center Name';
                            }
                        }

                        // Resolve Group IDs
                        if ($key === 'group_id' && !empty($value)) {
                            $group = \App\Models\Group::find($value);
                            if ($group) {
                                $value = trim($group->group_code);
                                $label = 'Group Code';
                            }
                        }

                        $formattedDetails[] = "<div class='mb-1'><strong>{$label}:</strong> {$value}</div>";
                    }

                    return empty($formattedDetails) ? '-' : implode('', $formattedDetails);
                })
                ->rawColumns(['details'])
                ->make(true);
        }
    }
}

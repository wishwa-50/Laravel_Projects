<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\Customer;
use App\Models\FieldStructureActivity;
use App\Models\Group;
use App\Models\Route;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Services\AccountCenterService;

class FieldStructureHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('action') && $request->action == 'get_entities') {
                return $this->getEntities($request->entity_type);
            }

            $data = FieldStructureActivity::query();

            // Filter by Structure Level (Entity Type)
            if ($request->has('entity_type') && !empty($request->entity_type)) {
                $data->where('entity_type', $request->entity_type);
            }

            // Generic Entity ID Filter11111
            if ($request->has('entity_id') && !empty($request->entity_id)) {
                $data->where('entity_id', $request->entity_id);
            }

            // Filter by Date Range
            if ($request->has('date_range') && !empty($request->date_range)) {
                $dates = explode(' to ', $request->date_range);
                if (count($dates) == 2) {
                    $data->whereBetween('created_at', [$dates[0] . ' 00:00:00', $dates[1] . ' 23:59:59']);
                } else {
                    $dates = explode(' - ', $request->date_range);
                    if (count($dates) == 2) {
                        $data->whereBetween('created_at', [$dates[0] . ' 00:00:00', $dates[1] . ' 23:59:59']);
                    }
                }
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? Carbon::parse($row->created_at)->format('Y-m-d H:i:s') : '-';
                })
                ->editColumn('entity_type', function ($row) {
                    return ucfirst($row->entity_type);
                })
                ->addColumn('description', function ($row) {
                    $action = ucwords(str_replace('_', ' ', $row->action));
                    $entity = $row->entity_name;

                    if (!$entity) {
                        if ($row->entity_type == 'route') {
                            $r = Route::find($row->entity_id);
                            $entity = $r ? $r->route_name : 'ID: ' . $row->entity_id;
                        } elseif ($row->entity_type == 'center') {
                            $c = Center::find($row->entity_id);
                            $entity = $c ? $c->center_name : 'ID: ' . $row->entity_id;
                        } elseif ($row->entity_type == 'group') {
                            $g = Group::find($row->entity_id);
                            $entity = $g ? $g->name : 'ID: ' . $row->entity_id;
                        } else {
                            $entity = 'ID: ' . $row->entity_id;
                        }
                    }

                    return '<span class="fw-bold">' . $action . '</span> - ' . $entity;
                })
                ->editColumn('user_name', function ($row) {
                    return $row->user_name ?? 'System';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button class="btn btn-sm btn-primary-soft rounded-pill px-3 fw-bold js-view-details" data-id="' . $row->id . '"><i class="bi bi-eye me-1"></i> View Details</button>';
                    return '<div class="text-end">' . $btn . '</div>';
                })
                ->rawColumns(['description', 'action'])
                ->make(true);
        }

        return view('pages.FieldStructure.History');
    }

    private function getEntities($type)
    {
        $data = [];
        switch ($type) {
            case 'route':
                $data = Route::select('id', 'route_name as name')->get();
                break;
            case 'center':
                $data = Center::select('id', 'center_name as name')->get();
                break;
            case 'group':
                $data = Group::select('id', 'name')->get();
                break;
            case 'member':
                $data = Customer::select('id', 'full_name as name')->limit(100)->get();
                break;
        }
        return response()->json($data);
    }

    public function show($id, AccountCenterService $service)
    {
        $activity = FieldStructureActivity::find($id);
        if (!$activity) return response()->json(['error' => 'Not found'], 404);

        // Parse details to modify if necessary
        $details = $activity->details;
        if (is_string($details)) {
            $details = json_decode($details, true);
        }

        // Resolve Officer IDs to Names using API
        if (is_array($details)) {
            $allUsers = collect($service->getSystemUsers());

            foreach ($details as $key => $value) {
                // Check for keys like 'officer_id', 'credit_officer_id', or arrays of IDs
                if (str_contains($key, 'officer') && $key !== 'officer_name') {
                    $resolveUser = function ($id) use ($allUsers) {
                        $user = $allUsers->firstWhere('idUser', (int)$id) ?: $allUsers->firstWhere('id', (int)$id);
                        if ($user) {
                            if (!empty($user['full_name'])) return $user['full_name'];
                            $fname = $user['first_name'] ?? '';
                            $lname = $user['last_name'] ?? '';
                            if ($fname || $lname) return trim("$fname $lname");
                            return $user['name'] ?? "User ID: $id";
                        }
                        return "User ID: $id";
                    };

                    if (is_array($value)) {
                        $names = array_map($resolveUser, $value);
                        $details[str_replace('_id', '_name', $key)] = $names;
                        unset($details[$key]);
                    } elseif (is_numeric($value)) {
                        $details[str_replace('_id', '_name', $key)] = $resolveUser($value);
                        unset($details[$key]);
                    }
                }
            }
            // Re-assign modified details
            $activity->details = $details;
        }

        return response()->json([
            'success' => true,
            'data' => $activity
        ]);
    }
}

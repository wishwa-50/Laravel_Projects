<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use App\Services\AccountCenterService;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Activity::query()
                ->when($request->user_name, function ($q, $userName) {
                    return $q->where('properties->causer_name', 'like', "%{$userName}%");
                })
                ->when($request->date, function ($q, $date) {
                    return $q->whereDate('created_at', $date);
                })
                ->when($request->event, function ($q, $event) {
                    if (in_array($event, ['login', 'logout'])) {
                        return $q->where(function ($query) use ($event) {
                            $query->where('event', $event)
                                ->orWhere('description', $event);
                        });
                    }
                    return $q->where('event', $event);
                });

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addColumn('causer_name', function ($activity) {
                    $causer_name = $activity->properties['causer_name'] ?? null;

                    if (!$causer_name && $activity->causer_id) {
                        $causer_name = $this->resolveUserName($activity->causer_id);
                    }

                    return $causer_name ?? ($activity->causer ? $activity->causer->Full_Name : 'System');
                })
                ->addColumn('subject_type_name', function ($activity) {
                    return class_basename($activity->subject_type);
                })
                ->addColumn('subject_name', function ($activity) {
                    if (class_basename($activity->subject_type) === 'User' && $activity->subject_id) {
                        return $this->resolveUserName($activity->subject_id);
                    }
                    $subject = $activity->subject;
                    if ($subject) {
                        return $subject->name ?? $subject->title ?? $subject->first_name ?? $subject->route_name ?? $subject->description ?? $subject->product_name ?? ($subject->id ? 'ID: ' . $subject->id : null);
                    }
                    return null;
                })
                ->addColumn('formatted_date', function ($activity) {
                    return $activity->created_at->format('Y-m-d');
                })
                ->addColumn('formatted_time', function ($activity) {
                    return $activity->created_at->format('h:i A');
                })
                ->addColumn('action', function ($activity) {
                    return '<button type="button" class="btn btn-sm btn-light border btn-action-pill shadow-sm view-activity-btn" data-id="' . $activity->id . '">
                                <i class="ri-eye-line text-primary me-1"></i> View
                            </button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('pages.ActivityLog.index');
    }

    public function show($id)
    {
        $activity = Activity::findOrFail($id);

        $causer_name = $activity->properties['causer_name'] ?? null;

        if (!$causer_name && $activity->causer_id) {
            $causer_name = $this->resolveUserName($activity->causer_id);
        }

        $causer_name = $causer_name ?? ($activity->causer ? $activity->causer->Full_Name : 'System');

        $subject = $activity->subject;
        $subject_name = null;
        if (class_basename($activity->subject_type) === 'User' && $activity->subject_id) {
            $subject_name = $this->resolveUserName($activity->subject_id);
        } elseif ($subject) {
            $subject_name = $subject->name ?? $subject->title ?? $subject->first_name ?? $subject->route_name ?? $subject->description ?? $subject->product_name ?? null;
        }

        $properties = $activity->properties;

        // Resolve IDs in properties (Officer IDs, etc.)
        if ($properties instanceof \Illuminate\Support\Collection || is_array($properties)) {
            $propsArray = $properties instanceof \Illuminate\Support\Collection ? $properties->toArray() : $properties;

            $resolveProps = function (&$subset) use (&$resolveProps) {
                foreach ($subset as $key => &$value) {
                    if (is_array($value)) {
                        $resolveProps($value);
                    } else {
                        // Resolve if key looks like a user/officer ID
                        if (
                            (str_contains($key, 'officer') || str_contains($key, 'user_id') || $key === 'idUser' || $key === 'causer_id')
                            && is_numeric($value)
                            && !str_contains($key, 'name')
                        ) {
                            $name = $this->resolveUserName($value);
                            // If we successfully got a name (not just "User ID: X"), we can append or replace
                            if ($name && !str_starts_with($name, 'User ID:')) {
                                $value = $name . ' (ID: ' . $value . ')';
                            }
                        }
                    }
                }
            };

            $resolveProps($propsArray);
            $properties = $propsArray;
        }

        return response()->json([
            'description' => $activity->description,
            'event' => $activity->event,
            'causer' => $causer_name,
            'created_at' => $activity->created_at->format('Y-m-d H:i:s'),
            'properties' => $properties,
            'subject_type' => class_basename($activity->subject_type),
            'subject_id' => $activity->subject_id,
            'subject_name' => $subject_name
        ]);
    }

    private function resolveUserName($id)
    {
        if (!$id) return 'N/A';

        // Use 1 minute cache if it defaults to ID, otherwise cache the actual name longer
        return Cache::remember('user_name_' . $id, 60, function () use ($id) {
            try {
                $service = app(AccountCenterService::class);
                $data = $service->getUserData($id);

                \Illuminate\Support\Facades\Log::info('AccountCenterService getUserData response for ID ' . $id . ':', ['data' => $data]);

                if ($data) {
                    // It could be under "user" (array of records)
                    if (isset($data['user']) && is_array($data['user']) && !empty($data['user'])) {
                        $user = $data['user'][0];
                        return $user['full_name'] ?? $user['name'] ?? 'User ID: ' . $id;
                    }
                    // It could be under "user" (single record)
                    elseif (isset($data['user']) && is_array($data['user']) && isset($data['user']['id'])) {
                        $user = $data['user'];
                        return $user['full_name'] ?? $user['name'] ?? 'User ID: ' . $id;
                    }
                    // It could be under "data"
                    elseif (isset($data['data']) && is_array($data['data'])) {
                        $user = isset($data['data'][0]) ? $data['data'][0] : $data['data'];
                        return $user['full_name'] ?? $user['name'] ?? 'User ID: ' . $id;
                    }
                    // Or right at the root if it's a direct resource response
                    elseif (isset($data['full_name']) || isset($data['name'])) {
                        return $data['full_name'] ?? $data['name'] ?? 'User ID: ' . $id;
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Error fetching user ' . $id . ': ' . $e->getMessage());
                return 'User ID: ' . $id;
            }
            return 'User ID: ' . $id;
        });
    }
}

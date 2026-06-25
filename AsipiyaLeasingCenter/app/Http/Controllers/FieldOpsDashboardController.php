<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\Customer;
use App\Models\Group;
use App\Models\GroupHasCustomer;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class FieldOpsDashboardController extends Controller
{
    public function index()
    {
        $routes     = Route::where('branch_id', session('branch_id'))
            // ->withCount('customers')
            ->get();
        $settings   = \App\Models\AppSettings::first();
        $routeLabel = Str::headline($settings->route_label ?? 'Route');
        $collectionType = $settings->collection_type ?? 'fixed';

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

        // Generate dynamic collection dates for the next 12 weeks
        $fixedCollectionDates = [];
        $customCollectionDates = [];
        
        $startDate = \Carbon\Carbon::today();
        $endDate = \Carbon\Carbon::today()->addWeeks(12);
        
        for ($date = clone $startDate; $date->lte($endDate); $date->addDay()) {
            $dayName = strtolower($date->format('l'));

            // Fixed logic
            if (in_array($dayName, $allowedDays)) {
                $fixedCollectionDates[] = $date->format('Y-m-d');
            }
            
            // Customizable logic
            $isCustomAllowed = false;
            if (in_array($dayName, $allowedCycleDays)) {
                $isCustomAllowed = true;
            } else {
                $weekOfMonth = ceil($date->day / 7);
                $weekPrefix = '';
                switch ($weekOfMonth) {
                    case 1: $weekPrefix = 'first_week_'; break;
                    case 2: $weekPrefix = 'second_week_'; break;
                    case 3: $weekPrefix = 'third_week_'; break;
                    case 4: $weekPrefix = 'fourth_week_'; break;
                    case 5: $weekPrefix = 'fifth_week_'; break;
                }
                if ($weekPrefix && in_array($weekPrefix . $dayName, $allowedCycleDays)) {
                    $isCustomAllowed = true;
                }
            }
            
            if ($isCustomAllowed) {
                $customCollectionDates[] = $date->format('Y-m-d');
            }
        }
        
        $collectionDates = $dayMap; // fallback
        
        return view('pages.FieldOps.FieldOpsDashboard', compact('routes', 'routeLabel', 'collectionType', 'allowedDays', 'allowedCycleDays', 'collectionDates', 'fixedCollectionDates', 'customCollectionDates'));
    }

    /**
     * AJAX: cascading dropdown options.
     * ?level=center&route_id=X
     * ?level=group&center_id=X
     * ?level=member&group_id=X
     */
    public function getCascadeOptions(Request $request)
    {
        $level = $request->input('level');

        if ($level === 'center') {
            $items = Center::where('route_id', $request->route_id)
                ->get(['id', 'center_name as name']);
            return response()->json($items);
        }

        if ($level === 'group') {
            $items = Group::where('center_id', $request->center_id)
                ->get(['id', 'group_code as name']);
            return response()->json($items);
        }

        if ($level === 'member') {
            $groupId = $request->group_id;
            $items = GroupHasCustomer::where('group_id', $groupId)
                ->with('customer')
                ->get()
                ->map(fn($c) => [
                    'id'   => $c->customer_id,
                    'name' => trim($c->customer->name_with_initials . ' - ' . $c->customer->contact_no . ' - ' . $c->customer->new_nic),
                ]);
            return response()->json($items);
        }

        return response()->json([]);
    }

    /**
     * AJAX: card data for the 4 Setup-tab info cards.
     */
    public function getCardData(Request $request)
    {
        $data = [];

        // ── Route (Collection Day) card ─────────────────────────
        if ($request->route_id) {
            $route = Route::find($request->route_id);
            if ($route) {
                $officers = collect([]);
                try {
                    $officers = $route->officers;
                } catch (\Throwable $e) {
                }

                $officersList = $officers->map(function ($o) {
                    $name = trim($o->officer_name ?? (($o->first_name ?? '') . ' ' . ($o->last_name ?? '')));
                    $parts = array_filter(explode(' ', $name));
                    $initials = 'FO';
                    if (count($parts) > 0) {
                        $first = array_shift($parts);
                        $last = array_pop($parts);
                        $initials = strtoupper(substr($first, 0, 1) . ($last ? substr($last, 0, 1) : ''));
                    }
                    return [
                        'id' => $o->idUser ?? $o->officer_id ?? $o->id_officer ?? $o->id ?? '',
                        'name' => $name,
                        'initials' => $initials
                    ];
                })->filter(function ($o) {
                    return !empty($o['name']);
                })->values()->toArray();

                $activeGroupsCount = Group::whereHas('center', fn($q) => $q->where('route_id', $request->route_id))->count();
                $activeMembersCount = GroupHasCustomer::whereHas('group.center', fn($q) => $q->where('route_id', $request->route_id))->count();
                $activeCentersCount = Center::where('route_id', $request->route_id)->count();

                $data['routeCard'] = [
                    'id'              => $route->id,
                    'name'            => $route->route_name,
                    'code'            => $route->root_code ?? '-',
                    'collection_type' => ucfirst($route->collection_type ?? '-'),
                    'day'             => $route->collection_day_full_name ?: ucfirst($route->collection_date ?? '-'),
                    'created_at'      => $route->created_at?->format('d F Y') ?? '-',
                    'officers'        => $officersList,
                    'active_groups_count' => $activeGroupsCount,
                    'active_members_count' => $activeMembersCount,
                    'active_centers_count' => $activeCentersCount,
                    'collection_day_name'  => $route->collection_day_name,
                ];
            }
        }

        // ── Center card ─────────────────────────────────────────
        if ($request->center_id) {
            $center = Center::with('customer')->find($request->center_id);
            if ($center) {
                $leaderName = '-';
                if ($center->customer) {
                    $leaderName = $center->customer->full_name ?: ($center->customer->name_with_initials ?: trim($center->customer->first_name . ' ' . $center->customer->last_name));
                    if (empty($leaderName)) $leaderName = '-';
                }
                $officerName = '-';
                $officerInitials = 'FO';
                if ($center->officer) {
                    $offData = $center->officer;
                    $user = (isset($offData->user) && is_array($offData->user) && !empty($offData->user)) ? $offData->user[0] : null;

                    if ($user) {
                        $user = (object) $user;
                        $officerName = trim($user->full_name ?? ($user->name ?? (($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))));
                    }

                    if (empty($officerName) || $officerName === '-') {
                        $officerName = '-';
                    } else {
                        $parts = array_filter(explode(' ', $officerName));
                        if (count($parts) > 0) {
                            $first = array_shift($parts);
                            $last = array_pop($parts);
                            $officerInitials = strtoupper(substr($first, 0, 1) . ($last ? substr($last, 0, 1) : ''));
                        }
                    }
                }

                $activeGroupsCount = Group::where('center_id', $request->center_id)->count();
                $activeMembersCount = GroupHasCustomer::whereHas('group', fn($q) => $q->where('center_id', $request->center_id))->count();

                $data['centerCard'] = [
                    'id'               => $center->id,
                    'name'             => $center->center_name,
                    'code'             => $center->center_code ?? '-',
                    'contact'          => $center->contact_no ?? '-',
                    'address'          => $center->adress ?? '-',
                    'in_charge'        => $leaderName,
                    'officer_name'     => $officerName,
                    'officer_initials' => $officerInitials,
                    'officer_id'       => $center->id_officer,
                    'scheduled_date_time' => $center->scheduled_date_time,
                    'active_groups_count' => $activeGroupsCount,
                    'active_members_count' => $activeMembersCount,
                    'created_at'       => $center->created_at?->format('d F Y') ?? '-',
                ];
            }
        }

        // ── Group card ──────────────────────────────────────────
        if ($request->group_id) {
            $group = Group::withCount(['groupCustomers as members_count'])->find($request->group_id);
            if ($group) {
                // Resolve leader name from Customer
                $leaderName = '-';
                if ($group->leader_id) {
                    $leader = Customer::find($group->leader_id);
                    if ($leader) {
                        $leaderName = trim($leader->first_name . ' ' . $leader->last_name);
                    }
                }
                $data['groupCard'] = [
                    'code'       => $group->group_code,
                    'leader'     => $leaderName,
                    'contact'    => $group->contact_no ?? '-',
                    'members'    => $group->members_count ?? 0,
                    'status'     => 'Active',
                    'created_at' => $group->created_at?->format('d F Y') ?? '-',
                ];
            }
        }

        // ── Member card ─────────────────────────────────────────
        if ($request->member_id) {
            $member = Customer::find($request->member_id);
            if ($member) {
                $data['memberCard'] = [
                    'id'         => $member->id,
                    'acc_cus_id' => $member->acc_center_cus_id,
                    'name'       => trim($member->name_with_initials),
                    'nic'        => $member->new_nic ?: ($member->nic ?? '-'),
                    'member_id'  => str_pad($member->id, 10, '0', STR_PAD_LEFT),
                    'status'     => ucfirst($member->status ?? 'Active'),
                    'gender'     => ucfirst($member->gender ?? '-'),
                    'contact'    => $member->contact_no ?? '-',
                    'address'    => trim(implode(', ', array_filter([$member->per_address_line_1, $member->per_address_line_2, $member->per_address_line_3]))) ?: '-',
                    'created_at' => $member->created_at?->format('d F Y') ?? '-',
                ];
            }
        }
        // ── Dashboard Insights (Today's Insights & Weekly Goal) ──
        $totalCenters = Center::count();
        $scheduledVisits = Center::whereNotNull('scheduled_date_time')->count();
        $now = now();
        
        // Simple heuristic for completed: scheduled time is in the past
        $completedVisits = Center::whereNotNull('scheduled_date_time')
            ->where('scheduled_date_time', '<', $now->toDateTimeString())
            ->count();
            
        // Heuristic for delayed: scheduled time is in the past by more than 2 hours (arbitrary)
        $delayedVisits = Center::whereNotNull('scheduled_date_time')
            ->where('scheduled_date_time', '<', $now->subHours(2)->toDateTimeString())
            ->count();

        $goalProgress = $totalCenters > 0 ? round(($scheduledVisits / $totalCenters) * 100) : 0;

        $data['dashboardInsights'] = [
            'scheduled' => $scheduledVisits,
            'completed' => $completedVisits,
            'delayed' => $delayedVisits,
            'goal_progress' => $goalProgress,
            'target_visits' => $totalCenters,
            'current_visits' => $scheduledVisits,
            'date_str' => $now->format('M d')
        ];

        return response()->json($data);
    }
 
    public function getRoutesDataTable(Request $request)
    {
        $query = Route::where('branch_id', session('branch_id'))
            ->withCount('customers as members_count')
            ->latest();
            
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('root_code', fn($row) => $row->root_code ?? '-')
            ->addColumn('route_name', fn($row) => $row->route_name)
            ->addColumn('collection_type', fn($row) => ucfirst($row->collection_type ?? '-'))
            ->addColumn('collection_day', fn($row) => $row->collection_day_full_name ?: '-')
            ->addColumn('members', fn($row) => $row->members_count ?? 0)
            ->addColumn('status', function ($row) {
                return '<span class="rt-badge-active">Active</span>';
            })
            ->addColumn('actions', function ($row) {
                return '<div class="d-flex justify-content-end gap-1">
                             <button class="fo-icon-btn js-edit-route" data-route=\'' . json_encode($row) . '\' title="Edit" style="background-color: #f3f4f6; color: #1f2937;"><i class="bi bi-pencil" style="font-size:.75rem;"></i></button>
                             <button class="fo-icon-btn js-select-route" data-id="' . $row->id . '" title="Select" style="background-color: #dbeafe; color: #2563eb;"><i class="bi bi-check-lg" style="font-size:.75rem;"></i></button>
                         </div>';
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }
 
    public function getCentersDataTable(Request $request)
    {
        $query = Center::where('route_id', $request->route_id)
            ->withCount(['groups', 'members'])
            ->with('customer');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('name', fn($row) => $row->center_name . ($row->center_code ? ' (' . $row->center_code . ')' : ''))
            ->addColumn('code', fn($row) => $row->center_code)
            ->addColumn('groups', fn($row) => $row->groups_count)
            ->addColumn('members', fn($row) => $row->members_count)
            ->addColumn('officer_display', function($row) {
                $off = $row->officer;
                if ($off) {
                    return $off->officer_name ?? ($off->name ?? ($off->user[0]['full_name'] ?? '-'));
                }
                return '<span class="text-muted">Unassigned</span>';
            })
            ->addColumn('schedule', function($row) {
                $start = $row->scheduled_date_time;
                $end = $row->scheduled_end_time;
                if ($start) {
                    $display = $start . ($end ? ' - ' . explode(' ', $end)[1] ?? $end : '');
                    return '<a href="javascript:void(0)" class="js-schedule-center text-primary fw-semibold text-decoration-none" data-id="' . $row->id . '" style="font-size:0.82rem;cursor:pointer;" title="Click to change schedule"><i class="bi bi-clock me-1"></i>' . e($display) . '</a>';
                }
                return '<a href="javascript:void(0)" class="js-schedule-center text-muted text-decoration-none" data-id="' . $row->id . '" style="font-size:0.82rem;cursor:pointer;" title="Set schedule"><i class="bi bi-clock me-1"></i>Not Set</a>';
            })
            ->addColumn('actions', function ($row) {
                $removeOfficerBtn = '';
                if ($row->id_officer) {
                    $removeOfficerBtn = '<button class="fo-icon-btn js-remove-center-officer-btn" data-id="' . $row->id . '" title="Remove Officer" style="background-color: #fee2e2; color: #dc2626;"><i class="bi bi-person-x" style="font-size:.75rem;"></i></button>';
                }

                $hasCoords = ($row->latitude && $row->longitude);
                $locStyle = $hasCoords ? 'background-color: #dcfce7; color: #15803d; border-color: #16a34a;' : 'background-color: #f3f4f6; color: #6b7280;';
                $locTitle = $hasCoords ? 'Location (Set)' : 'Location (Not Set)';

                return '<div class="d-flex justify-content-end gap-1">
                            <button class="fo-icon-btn js-assign-center-officer-table-btn" data-id="' . $row->id . '" data-officer-id="' . ($row->id_officer ?? '') . '" title="Assign Officer" style="background-color: #e0e7ff; color: #4338ca;"><i class="bi bi-person-plus" style="font-size:.75rem;"></i></button>
                            ' . $removeOfficerBtn . '
                            <button class="fo-icon-btn js-center-location-btn" data-id="' . $row->id . '" data-lat="' . ($row->latitude ?? '') . '" data-lng="' . ($row->longitude ?? '') . '" title="' . $locTitle . '" style="' . $locStyle . '"><i class="bi bi-geo-alt" style="font-size:.75rem;"></i></button>
                            <button class="fo-icon-btn edit-center" data-id="' . $row->id . '" title="Edit" style="background-color: #f3f4f6; color: #1f2937;"><i class="bi bi-pencil" style="font-size:.75rem;"></i></button>
                            <button class="fo-icon-btn js-select-center" data-id="' . $row->id . '" title="Select" style="background-color: #dbeafe; color: #2563eb;"><i class="bi bi-check-lg" style="font-size:.75rem;"></i></button>
                        </div>';
            })
            ->rawColumns(['schedule', 'actions'])
            ->make(true);
    }

    public function getGroupsDataTable(Request $request)
    {
        $query = Group::query()
            ->withCount(['groupCustomers as members_count'])
            ->with('leader');

        if ($request->center_id) {
            $query->where('center_id', $request->center_id);
        } elseif ($request->route_id) {
            $query->whereHas('center', function($q) use ($request) {
                $q->where('route_id', $request->route_id);
            });
        } else {
            // Default to empty if no filters provided to prevent loading everything
            $query->whereRaw('1=0');
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('code', fn($row) => $row->group_code)
            ->addColumn('leader', fn($row) => $row->leader ? trim($row->leader->first_name . ' ' . $row->leader->last_name) : 'N/A')
            ->addColumn('members', fn($row) => $row->members_count)
            ->addColumn('actions', function ($row) {
                return '<div class="d-flex justify-content-end gap-1">
                            <button class="fo-icon-btn edit-group" data-id="' . $row->id . '" title="Edit" style="background-color: #f3f4f6; color: #1f2937;"><i class="bi bi-pencil" style="font-size:.75rem;"></i></button>
                            <button class="fo-icon-btn js-select-group" data-id="' . $row->id . '" title="Select" style="background-color: #dbeafe; color: #2563eb;"><i class="bi bi-check-lg" style="font-size:.75rem;"></i></button>
                        </div>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function getMembersDataTable(Request $request)
    {
        $query = GroupHasCustomer::query()
            ->with(['customer', 'customer.savingAccounts']);

        if ($request->group_id) {
            $query->where('group_id', $request->group_id);
        } elseif ($request->center_id) {
            $query->whereHas('group', function($q) use ($request) {
                $q->where('center_id', $request->center_id);
            });
        } elseif ($request->route_id) {
            $query->whereHas('group.center', function($q) use ($request) {
                $q->where('route_id', $request->route_id);
            });
        } else {
            // Default to empty
            $query->whereRaw('1=0');
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('name', fn($row) => trim($row->customer->name_with_initials))
            ->addColumn('nic', fn($row) => $row->customer->new_nic ?: $row->customer->nic)
            ->addColumn('loan', function ($row) {
                // This logic might need adjustment based on where 'loan' amount comes from
                return '0.00';
            })
            ->addColumn('outstanding', function ($row) {
                // This logic might need adjustment
                return '0.00';
            })
            ->addColumn('actions', function ($row) {
                return '<div class="d-flex justify-content-end gap-1">
                            <button class="fo-icon-btn view-member" data-id="' . $row->customer_id . '" title="View" style="background-color: #f3f4f6; color: #1f2937;"><i class="bi bi-eye" style="font-size:.75rem;"></i></button>
                        </div>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function updateSchedule(Request $request)
    {
        $request->validate([
            'center_id'           => 'required|exists:centers,id',
            'scheduled_date_time' => 'required', // "Monday 06:00"
            'scheduled_end_time' => 'required|after:scheduled_date_time' // "Monday 06:00"
        ]);

        $centerId = $request->center_id;
        $center = Center::findOrFail($centerId);
        
        $dateTimeInput = $request->scheduled_date_time; // e.g., "Monday 06:00"
        $endTimeInput = $request->scheduled_end_time;   // e.g., "Monday 08:00"
        
        $officerId = $center->id_officer;

        if (!$officerId) {
            return response()->json([
                'success' => false,
                'message' => "This center has no assigned Field Officer. Please assign an officer first."
            ], 422);
        }

        // Validate overlapping schedule for the same officer
        // Input: "Monday 06:00" -> split to day and time
        $parts = explode(' ', $dateTimeInput);
        $inputDay = $parts[0] ?? '';
        $inputStartTime = $parts[1] ?? '';
        
        $endParts = explode(' ', $endTimeInput);
        $inputEndTime = $endParts[1] ?? '';

        if (!$inputDay || !$inputStartTime || !$inputEndTime) {
             return response()->json(['success' => false, 'message' => 'Invalid date/time format.'], 422);
        }

        $existingSchedules = Center::where('id_officer', $officerId)
            ->where('id', '!=', $centerId)
            ->whereNotNull('scheduled_date_time')
            ->get();

        foreach ($existingSchedules as $existing) {
            $eParts = explode(' ', $existing->scheduled_date_time);
            $eDay = $eParts[0] ?? '';
            $eStart = $eParts[1] ?? '';
            
            $eEndParts = explode(' ', $existing->scheduled_end_time);
            $eEnd = $eEndParts[1] ?? '';

            if ($eDay === $inputDay) {
                // Check for overlap: (StartA < EndB) and (EndA > StartB)
                if ($inputStartTime < $eEnd && $inputEndTime > $eStart) {
                    return response()->json([
                        'success' => false,
                        'message' => "Overlap detected: This officer is already scheduled for Center '{$existing->center_name}' on {$eDay} from {$eStart} to {$eEnd}."
                    ], 422);
                }
            }
        }

        $oldSchedule = $center->scheduled_date_time;
        $center->update([
            'scheduled_date_time' => $dateTimeInput,
            'scheduled_end_time' => $endTimeInput
        ]);

        // Log Activity
        \App\Models\FieldStructureActivity::create([
            'user_id'     => user_data('idUser'),
            'user_name'   => user_data('full_name'),
            'branch_id'   => session('branch_id'),
            'action'      => 'reschedule',
            'entity_type' => 'center',
            'entity_id'   => $center->id,
            'entity_name' => $center->center_name,
            'details'     => [
                'old_schedule' => $oldSchedule,
                'new_schedule' => $dateTimeInput,
                'end_time'     => $endTimeInput,
                'officer_id'   => $officerId
            ],
            'ip_address'  => request()->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Center schedule updated successfully!'
        ]);
    }

    public function getSchedulesDataTable(Request $request)
    {
        $query = Center::whereNotNull('scheduled_date_time')
            // ->where('branch_id', session('branch_id')) // Assuming branch context is needed
            ->with(['route', 'customer']);

        // Hierarchical Filters
        if ($request->route_id) {
            $query->where('route_id', $request->route_id);
        }
        if ($request->center_id) {
            $query->where('id', $request->center_id);
        }

        // Calendar Date Range Filter
        // Bypassed: since we store raw days (e.g. "Monday 06:00"), DB-level absolute whereBetween fails.
        // We fetch all scheduled items and map them to the calendar week dynamically below.
        /*
        if ($request->has('start') && $request->has('end')) {
            $query->whereBetween('scheduled_date_time', [$request->start, $request->end]);
        }
        */

        if ($request->is_calendar) {
            $data = $query->get()->map(function($row) use ($request) {
                $off = $row->officer;
                $officerName = 'Unassigned';
                if ($off) {
                    $officerName = $off->officer_name ?? ($off->name ?? ($off->user[0]['full_name'] ?? '-'));
                }
                
                $scheduledString = $row->scheduled_date_time;
                $scheduledEndString = $row->scheduled_end_time;
                
                $scheduledAt = null;
                $scheduledEndAt = null;
                
                if ($request->has('start')) {
                    $startBound = \Carbon\Carbon::parse($request->start);
                    $parts = explode(' ', $scheduledString);
                    if (count($parts) >= 2 && in_array(strtolower($parts[0]), ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])) {
                        $dayName = strtolower($parts[0]);
                        $time = $parts[1];
                        
                        $mappedDate = $startBound->copy();
                        for ($i = 0; $i < 7; $i++) {
                            if (strtolower($mappedDate->englishDayOfWeek) === $dayName) {
                                break;
                            }
                            $mappedDate->addDay();
                        }
                        
                        try {
                            $mappedDate->setTimeFromTimeString($time);
                            $scheduledAt = $mappedDate->toDateTimeString();
                        } catch(\Exception $e) {}
                        
                        if ($scheduledEndString) {
                            $endParts = explode(' ', $scheduledEndString);
                            $endTime = count($endParts) >= 2 ? $endParts[1] : $scheduledEndString;
                            $mappedEndDate = $mappedDate->copy();
                            try {
                                $mappedEndDate->setTimeFromTimeString($endTime);
                                $scheduledEndAt = $mappedEndDate->toDateTimeString();
                            } catch(\Exception $e) {}
                        }
                    } else {
                        // fallback to natural parsing if it is already a full DB date
                        $scheduledAt = $scheduledString ? \Carbon\Carbon::parse($scheduledString)->toDateTimeString() : null;
                        $scheduledEndAt = $scheduledEndString ? \Carbon\Carbon::parse($scheduledEndString)->toDateTimeString() : null;
                    }
                }
                
                return [
                    'id'           => $row->id,
                    'center_name'  => $row->center_name,
                    'route_name'   => $row->route ? $row->route->route_name : '-',
                    'scheduled_at' => $scheduledAt,
                    'scheduled_end_at' => $scheduledEndAt,
                    'officer'      => $officerName,
                ];
            })->filter(function($row) {
                return $row['scheduled_at'] !== null;
            })->values();
            
            return response()->json(['data' => $data]);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('route_name', fn($row) => $row->route ? $row->route->route_name : '-')
            ->addColumn('center_name', fn($row) => $row->center_name)
            ->addColumn('scheduled_at', fn($row) => $row->scheduled_date_time ?: '-')
            ->addColumn('scheduled_end_at', fn($row) => $row->scheduled_end_time ?: '-')
            ->addColumn('officer', function($row) {
                $off = $row->officer;
                if ($off) {
                    return $off->officer_name ?? ($off->name ?? ($off->user[0]['full_name'] ?? '-'));
                }
                return 'Unassigned';
            })
            ->addColumn('status', function ($row) {
                $now = now();
                $scheduled = \Carbon\Carbon::parse($row->scheduled_date_time);
                if ($scheduled->isPast()) {
                    return '<span class="badge bg-secondary rounded-pill">Completed</span>';
                }
                return '<span class="badge bg-success rounded-pill">Upcoming</span>';
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    public function allSchedules()
    {
        return view('pages.FieldOps.AllSchedules');
    }

    public function updateCoordinates(Request $request)
    {
        $request->validate([
            'center_id' => 'required|exists:centers,id',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $center = Center::findOrFail($request->center_id);
        $center->update([
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Center coordinates updated successfully!'
        ]);
    }
}

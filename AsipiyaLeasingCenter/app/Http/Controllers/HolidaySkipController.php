<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCompanyHolidaySkipRequest;
use App\Http\Requests\StoreTargetedSkipRequest;
use App\Models\CompanyHolidaySkip;
use App\Models\DueSkip;
use App\Models\CostomizedSkipDate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Route;
use App\Models\Center;
use App\Models\Group;
use App\Models\Product;
use App\Models\CustomerLoan;


class HolidaySkipController extends Controller
{
    public function index()
    {
        return view('pages.HolidaySkip.index');
    }

    public function storeGlobalHoliday(StoreCompanyHolidaySkipRequest $request)
    {
        try {
            DB::beginTransaction();

            CompanyHolidaySkip::create([
                'date' => $request->effective_date,
                'reason' => $request->reason,
                'created_by' => user_data('idUser'),
                'status' => 'Pending'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Global Holiday added successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding the holiday.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function storeTargetedSkip(StoreTargetedSkipRequest $request)
    {
        try {
            DB::beginTransaction();

            // Create or Find a pending DueSkip for this specific scope/target combo
            $dueSkip = DueSkip::firstOrCreate(
                [
                    'skip_type' => $request->skip_scope,
                    'skip_type_value' => $request->target_selection,
                    'status' => 'Pending',
                    'skip_method' => 'Bulk'
                ],
                [
                    'reason' => $request->skip_reason,
                    'requested_by' => Auth::id(),
                    'requested_at' => now(),
                ]
            );

            // Add the new date to this targeted skip
            CostomizedSkipDate::create([
                'due_skip_id' => $dueSkip->id,
                'skip_date' => $request->target_skip_date,
                'reason' => $request->skip_reason,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Custom date added to execution list successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding the custom date.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getCustomDatesData()
    {
        $query = CostomizedSkipDate::whereHas('dueSkip', function ($q) {
            $q->where('status', 'Pending');
        })->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->editColumn('skip_date', function ($dateRow) {
                return '<span class="fw-bold text-dark">' . \Carbon\Carbon::parse($dateRow->skip_date)->format('Y-m-d') . '</span>';
            })
            ->addColumn('action', function ($dateRow) {
                // Return delete button
                return '<button class="btn btn-link text-muted p-0 delete-custom-date" data-id="' . $dateRow->id . '"><i class="bi bi-trash"></i></button>';
            })
            ->rawColumns(['skip_date', 'action'])
            ->make(true);
    }

    public function deleteCustomDate($id)
    {
        try {
            $date = CostomizedSkipDate::findOrFail($id);
            $date->delete();

            return response()->json([
                'success' => true,
                'message' => 'Custom date removed successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove custom date.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getGlobalHolidaysData()
    {
        $query = CompanyHolidaySkip::query()->orderBy('date', 'desc');

        return DataTables::of($query)
            ->editColumn('date', function ($holiday) {
                return '<span class="fw-bold text-dark">' . \Carbon\Carbon::parse($holiday->date)->format('Y-m-d') . '</span>';
            })
            ->editColumn('created_at', function ($holiday) {
                return $holiday->created_at ? $holiday->created_at->format('Y-m-d H:i') : '-';
            })
            ->addColumn('action', function ($holiday) {
                // Return delete button
                return '<button class="btn btn-link text-muted p-0 delete-global-holiday" data-id="' . $holiday->id . '"><i class="bi bi-trash"></i></button>';
            })
            ->rawColumns(['date', 'action'])
            ->make(true);
    }

    public function getData()
    {
        $query = DueSkip::query()->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->addColumn('timestamp', function ($skip) {
                $date = $skip->created_at ? $skip->created_at->format('Y-m-d') : '-';
                $time = $skip->created_at ? $skip->created_at->format('H:i') : '-';
                return '<td class="small"><span class="fw-bold text-dark d-block">' . $date . '</span><span class="text-muted">' . $time . '</span></td>';
            })
            ->addColumn('id_badge', function ($skip) {
                return '<td><span class="badge badge-soft-secondary text-dark border rounded-pill px-2 py-1">SKP-' . $skip->id . '</span></td>';
            })
            ->editColumn('reason', function ($skip) {
                return '<td><span class="fw-bold text-dark d-block">' . $skip->reason . '</span></td>';
            })
            ->editColumn('skip_type', function ($skip) {
                $icon = 'bi-signpost';
                if ($skip->skip_type == 'center') $icon = 'bi-funnel';
                else if ($skip->skip_type == 'all') $icon = 'bi-arrow-down-up';

                return '<td class="text-muted"><i class="bi ' . $icon . ' me-1"></i> ' . ucfirst($skip->skip_type) . '</td>';
            })
            ->editColumn('skip_type_value', function ($skip) {
                return '<td class="fw-bold text-dark">' . ($skip->skip_type_value ?? 'Global') . '</td>';
            })
            ->addColumn('type', function ($skip) {
                return '<td><span class="text-primary fw-medium"><i class="bi bi-circle-fill me-1" style="font-size:0.35rem; vertical-align: middle;"></i> ' . $skip->skip_method . '</span></td>';
            })
            ->addColumn('authorized_by', function ($skip) {
                $adminName = 'System.Admin'; // Placeholder for auth mapped name
                return '<td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2 text-muted fw-bold border" style="width:24px; height:24px; font-size:0.7rem;">S</div>
                                <span class="small fw-bold text-dark">' . $adminName . '</span>
                            </div>
                        </td>';
            })
            ->addColumn('actions', function ($skip) {
                return '<td class="text-end"><button class="btn btn-link text-primary fw-medium text-decoration-none small view-skip-report" data-id="' . $skip->id . '">View Report <span style="font-size:0.6rem; vertical-align: 1px;" class="ms-1">▶</span></button></td>';
            })
            ->rawColumns(['timestamp', 'id_badge', 'reason', 'skip_type', 'skip_type_value', 'type', 'authorized_by', 'actions'])
            ->make(true);
    }

    public function getTargetOptions(Request $request)
    {
        $scope = $request->scope;
        $options = [];

        switch ($scope) {
            case 'branch':
                $options = DB::table('branch')->get()->map(function ($item) {
                    return ['id' => $item->id, 'text' => $item->branch_name . ' (' . $item->branch_code . ')'];
                });
                break;
            case 'center':
                $options = Center::all()->map(function ($item) {
                    return ['id' => $item->id, 'text' => $item->center_name . ' (' . $item->center_code . ')'];
                });
                break;
            case 'route':
                $options = Route::all()->map(function ($item) {
                    return ['id' => $item->id, 'text' => $item->route_name . ' (' . $item->route_code . ')'];
                });
                break;
            case 'product':
                $options = Product::where('status', 'active')->get()->map(function ($item) {
                    return ['id' => $item->id, 'text' => $item->product_name];
                });
                break;
            case 'individual':
                $options = CustomerLoan::with('customer')->where('status', 'active')->get()->map(function ($item) {
                    return ['id' => $item->id, 'text' => $item->loan_number . ' - ' . ($item->customer->full_name ?? 'N/A')];
                });
                break;
        }

        return response()->json($options);
    }

    public function getStatusData()
    {
        $upcomingHoliday = CompanyHolidaySkip::where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->first();

        return response()->json([
            'upcoming_holiday' => $upcomingHoliday ? \Carbon\Carbon::parse($upcomingHoliday->date)->format('M d, Y') : '-',
            'pending_recalcs' => '0 Tasks', // Placeholder
            'system_status' => 'Synchronized'
        ]);
    }

    public function deleteGlobalHoliday($id)
    {
        try {
            $holiday = CompanyHolidaySkip::findOrFail($id);
            $holiday->delete();

            return response()->json([
                'success' => true,
                'message' => 'Global Holiday removed successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove holiday.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSkipReport($id)
    {
        try {
            $skip = DueSkip::with(['installmentSkips.loan.customer'])->findOrFail($id);

            $data = [
                'id' => $skip->id,
                'reason' => $skip->reason,
                'type' => $skip->skip_type,
                'value' => $skip->skip_type_value ?? 'Global',
                'method' => $skip->skip_method,
                'status' => $skip->status,
                'affected_loans' => $skip->installmentSkips->groupBy('customer_loan_id')->count(),
                'total_skips' => $skip->installmentSkips->count(),
                'details' => $skip->installmentSkips->take(100)->map(function ($item) {
                    return [
                        'loan_no' => $item->loan->loan_number ?? 'N/A',
                        'customer' => $item->loan->customer->full_name ?? 'N/A',
                        'old_date' => $item->old_installment_date,
                        'new_date' => $item->new_installment_date,
                    ];
                })
            ];

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load report.'], 500);
        }
    }
}

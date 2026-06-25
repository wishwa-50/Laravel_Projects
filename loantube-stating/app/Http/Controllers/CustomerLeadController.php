<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerLeadRequest;
use App\Models\AppSettings;
use App\Models\CustomerLead;
use App\Models\LeadBankAccount;
use App\Models\LeadHasImages;
use App\Models\BusinessCategory;
use App\Models\LeadOccupation;
use App\Models\SettingsDocumentType;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateCustomerLeadRequest;
use App\Models\Customer;
use App\Models\Route;
use Log;
use Yajra\DataTables\Facades\DataTables;
use App\Models\CustomerLeadFirstVisit;
use App\Models\CustomerLeadSecondVisit;
use App\Models\CustomerLeadAgreementSigning;
use App\Models\CustomerLeadHasComment;
use App\Models\CollectorHasRoute;
use App\Models\CollectorHasLeadForOperations;
use App\Models\User;

class CustomerLeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->where('status', 'pending-approved')->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            }

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', 6)->get();

            // dd($routes);

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // FetcapprovalIndex2h Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.newleadcreate', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function initialApprovalList(Request $request)
    {
        if ($request->ajax()) {

            try {

                $data = CustomerLead::whereNull('deleted_at')
                    ->with(['images', 'businessCategory', 'occupations', 'bankAccounts', 'firstVisit', 'secondVisit', 'agreementSigning', 'comments.uploader', 'collectorAssignment.route', 'collectorAssignment.collector'])
                    ->latest();

                return \Yajra\DataTables\Facades\DataTables::of($data)
                    ->addIndexColumn()
                    ->filterColumn('name_with_initials', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('name_with_initials', 'like', "%{$keyword}%")
                                ->orWhere('full_name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('contact_no_01', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('contact_no_01', 'like', "%{$keyword}%")
                                ->orWhere('phone_number', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('postal_city', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('postal_city', 'like', "%{$keyword}%")
                                ->orWhere('address', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('is_visited', function ($query, $keyword) {
                        $query->where('is_visited', $keyword);
                    })
                    ->filter(function ($query) use ($request) {
                        if ($request->has('status') && !empty($request->status)) {
                            $status = $request->status;
                            if (is_string($status) && str_contains($status, ',')) {
                                $status = explode(',', $status);
                            }

                            if (is_array($status)) {
                                $query->whereIn('status', $status);
                            } else {
                                $query->where('status', $status);
                            }
                        }

                        if ($request->has('search') && !empty($request->search['value'])) {
                            $keyword = $request->search['value'];
                            $query->where(function ($q) use ($keyword) {
                                $q->where('id', 'like', "%{$keyword}%")
                                    ->orWhere('full_name', 'like', "%{$keyword}%")
                                    ->orWhere('name_with_initials', 'like', "%{$keyword}%")
                                    ->orWhere('phone_number', 'like', "%{$keyword}%")
                                    ->orWhere('contact_no_01', 'like', "%{$keyword}%")
                                    ->orWhere('new_nic', 'like', "%{$keyword}%")
                                    ->orWhere('customer_code', 'like', "%{$keyword}%")
                                    ->orWhere('city', 'like', "%{$keyword}%")
                                    ->orWhere('postal_city', 'like', "%{$keyword}%");
                            });
                        }

                        if ($request->has('is_visited') && $request->is_visited !== null && $request->is_visited !== '') {
                            $query->where('is_visited', $request->is_visited);
                        }
                    })
                    ->addColumn('name_with_initials', function ($row) {
                        if (!empty($row->name_with_initials)) {
                            return $row->name_with_initials;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        }

                        $parts = preg_split('/\s+/', $fullName);
                        if (count($parts) > 1) {
                            $lastName = array_pop($parts);
                            $initials = '';
                            foreach ($parts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1)) . '.';
                            }
                            return $initials . ' ' . ucfirst($lastName);
                        }

                        return ucfirst($fullName);
                    })
                    ->addColumn('contact_no_01', function ($row) {
                        if (!empty($row->contact_no_01)) {
                            return $row->contact_no_01;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        } else {
                            return $row->phone_number;
                        }
                    })
                    ->addColumn('contact_no_02', function ($row) {
                        if (!empty($row->contact_no_02)) {
                            return $row->contact_no_02;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('postal_city', function ($row) {
                        if (!empty($row->postal_city)) {
                            return $row->postal_city;
                        } else {
                            return $row->address;
                        }
                    })
                    ->addColumn('route_name', function ($row) {
                        if (!empty($row->route->name)) {
                            return $row->route->name;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('lead_officer', function ($row) {
                        if (!empty($row->route->name)) {
                            return $row->route->name;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('recovery_officer', function ($row) {
                        // 1. Get the list of IDs from the pivot table 📍
                        $collectorIds = \App\Models\CollectorHasRoute::where('route_id', $row->route_id)
                            ->pluck('collector_id');

                        if ($collectorIds->isNotEmpty()) {
                            // 2. Filter the User table directly using those IDs 👤
                            $names = \App\Models\User::whereIn('id', $collectorIds)
                                ->pluck('Full_Name');

                            return $names->implode(', ');
                        }

                        return '-';
                    })
                    ->addColumn('status', function ($row) {
                        $status = $row->status ?? 'pending';
                        $class = match ($status) {
                            'pending' => 'bg-warning text-dark',
                            'pending-approved' => 'bg-info text-white',
                            'approve-for-first-visit-in-progress' => 'bg-primary text-white opacity-75',
                            'approved-for-first-visit' => 'bg-primary text-white',
                            'approve-for-second-visit-in-progress' => 'bg-indigo text-white', // Using indigo if available, otherwise primary
                            'approved-for-second-visit' => 'bg-purple text-white',   // Using purple if available, otherwise secondary
                            'document-sigining-in-progress' => 'bg-teal text-white',
                            'document-siginig-complete' => 'bg-success text-white',
                            'mapped-to-customer' => 'bg-success text-white',
                            'rejected' => 'bg-danger text-white',
                            default => 'bg-secondary text-white',
                        };

                        // Define custom hex colors for a more precise spectrum if preferred
                        $colors = [
                            'pending' => '#ffc107',
                            'pending-approved' => '#0dcaf0',
                            'approve-for-first-visit-in-progress' => '#3a86ff',
                            'approved-for-first-visit' => '#0d6efd',
                            'approve-for-second-visit-in-progress' => '#8338ec',
                            'approved-for-second-visit' => '#6610f2',
                            'document-sigining-in-progress' => '#20c997',
                            'document-siginig-complete' => '#198754',
                            'mapped-to-customer' => '#157347',
                            'rejected' => '#dc3545',
                        ];

                        $color = $colors[$status] ?? '#6c757d';
                        $text = strtoupper(str_replace('-', ' ', $status));

                        return '<span class="badge rounded-pill px-3 py-2" style="background-color: ' . $color . '; color: white; font-size: 0.65rem; letter-spacing: 0.5px;">' . $text . '</span>';
                    })

                    ->addColumn('action', function ($row) {
                        $viewBtn = '<a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill me-1 js-view-product" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="View Details"><i class="bi bi-eye"></i> View</a>';
                        $editBtn = '<a href="javascript:void(0)" class="btn btn-warning btn-sm rounded-pill me-1 js-edit-lead" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="Edit Lead"><i class="bi bi-pencil-square"></i> Edit</a>';
                        $deleteBtn = '<a href="' . route('leads.index', $row->id) . '" class="btn btn-danger btn-sm rounded-pill me-1 js-delete-trigger" data-url="' . route('leads.index', $row->id) . '" data-bs-toggle="tooltip" title="Delete Product"><i class="bi bi-trash"></i></a>';

                        $assignRouteBtn = '';

                        // New Assign Route Button
                        $leadName = addslashes($row->name_with_initials ?? $row->full_name ?? '');
                        $leadInfo = "{$row->id}-{$row->new_nic}-{$leadName}";
                        $assignRouteBtn = '<a href="javascript:void(0)" class="btn btn-success btn-sm rounded-pill js-assign-route" data-id="' . $row->id . '" data-lead-info="' . $leadInfo . '" data-route-id="' . $row->route_id . '" data-bs-toggle="tooltip" title="Assign Route"><i class="bi bi-person-lines-fill"></i> Assign Route</a>';


                        return '<div class="d-flex justify-content-end">' . $viewBtn . $editBtn . $deleteBtn . $assignRouteBtn . '</div>';
                    })
                    ->addColumn('status_raw', function ($row) {
                        return $row->status ?? 'pending';
                    })
                    ->addColumn('business_address_01', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_01 ?? '-';
                    })
                    ->addColumn('business_address_02', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_02 ?? '-';
                    })
                    ->addColumn('business_address_03', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_03 ?? '-';
                    })
                    ->addColumn('lead_officer_for_lead_operation', function ($row) {
                        return $row->collectorAssignment->collector->Full_Name ?? '-';
                    })
                    ->addColumn('route_for_lead_operation', function ($row) {
                        return $row->collectorAssignment->route->name ?? '-';
                    })
                    ->rawColumns(['name_with_initials', 'status', 'action'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        return view('pages.Products.ViewProduct');
    }

    public function pendingApprovalList(Request $request)
    {
        if ($request->ajax()) {

            try {

                $data = CustomerLead::whereNull('deleted_at')
                    ->with(['images', 'businessCategory', 'occupations', 'bankAccounts', 'firstVisit', 'secondVisit', 'agreementSigning', 'comments.uploader'])
                    ->latest();

                return \Yajra\DataTables\Facades\DataTables::of($data)
                    ->addIndexColumn()
                    ->filterColumn('name_with_initials', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('name_with_initials', 'like', "%{$keyword}%")
                                ->orWhere('full_name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('contact_no_01', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('contact_no_01', 'like', "%{$keyword}%")
                                ->orWhere('phone_number', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('postal_city', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('postal_city', 'like', "%{$keyword}%")
                                ->orWhere('address', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('is_visited', function ($query, $keyword) {
                        $query->where('is_visited', $keyword);
                    })
                    ->filter(function ($query) use ($request) {
                        if ($request->has('status') && !empty($request->status)) {
                            $status = $request->status;
                            if (is_string($status) && str_contains($status, ',')) {
                                $status = explode(',', $status);
                            }

                            if (is_array($status)) {
                                $query->whereIn('status', $status);
                            } else {
                                $query->where('status', $status);
                            }
                        }

                        if ($request->has('search') && !empty($request->search['value'])) {
                            $keyword = $request->search['value'];
                            $query->where(function ($q) use ($keyword) {
                                $q->where('id', 'like', "%{$keyword}%")
                                    ->orWhere('full_name', 'like', "%{$keyword}%")
                                    ->orWhere('name_with_initials', 'like', "%{$keyword}%")
                                    ->orWhere('phone_number', 'like', "%{$keyword}%")
                                    ->orWhere('contact_no_01', 'like', "%{$keyword}%")
                                    ->orWhere('new_nic', 'like', "%{$keyword}%")
                                    ->orWhere('customer_code', 'like', "%{$keyword}%")
                                    ->orWhere('city', 'like', "%{$keyword}%")
                                    ->orWhere('postal_city', 'like', "%{$keyword}%");
                            });
                        }

                        if ($request->has('is_visited') && $request->is_visited !== null && $request->is_visited !== '') {
                            $query->where('is_visited', $request->is_visited);
                        }
                    })
                    ->addColumn('name_with_initials', function ($row) {
                        if (!empty($row->name_with_initials)) {
                            return $row->name_with_initials;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        }

                        $parts = preg_split('/\s+/', $fullName);
                        if (count($parts) > 1) {
                            $lastName = array_pop($parts);
                            $initials = '';
                            foreach ($parts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1)) . '.';
                            }
                            return $initials . ' ' . ucfirst($lastName);
                        }

                        return ucfirst($fullName);
                    })
                    ->addColumn('contact_no_01', function ($row) {
                        if (!empty($row->contact_no_01)) {
                            return $row->contact_no_01;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        } else {
                            return $row->phone_number;
                        }
                    })
                    ->addColumn('contact_no_02', function ($row) {
                        if (!empty($row->contact_no_02)) {
                            return $row->contact_no_02;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('postal_city', function ($row) {
                        if (!empty($row->postal_city)) {
                            return $row->postal_city;
                        } else {
                            return $row->address;
                        }
                    })
                    ->addColumn('route_name', function ($row) {
                        if (!empty($row->route->name)) {
                            return $row->route->name;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('recovery_officer', function ($row) {
                        // 1. Get the list of IDs from the pivot table 📍
                        $collectorIds = \App\Models\CollectorHasRoute::where('route_id', $row->route_id)
                            ->pluck('collector_id');

                        if ($collectorIds->isNotEmpty()) {
                            // 2. Filter the User table directly using those IDs 👤
                            $names = \App\Models\User::whereIn('id', $collectorIds)
                                ->pluck('Full_Name');

                            return $names->implode(', ');
                        }

                        return '-';
                    })
                    ->addColumn('status', function ($row) {
                        $status = $row->status ?? 'pending';
                        $class = match ($status) {
                            'pending' => 'bg-warning text-dark',
                            'pending-approved' => 'bg-info text-white',
                            'approve-for-first-visit-in-progress' => 'bg-primary text-white opacity-75',
                            'approved-for-first-visit' => 'bg-primary text-white',
                            'approve-for-second-visit-in-progress' => 'bg-indigo text-white', // Using indigo if available, otherwise primary
                            'approved-for-second-visit' => 'bg-purple text-white',   // Using purple if available, otherwise secondary
                            'document-sigining-in-progress' => 'bg-teal text-white',
                            'document-siginig-complete' => 'bg-success text-white',
                            'mapped-to-customer' => 'bg-success text-white',
                            'rejected' => 'bg-danger text-white',
                            default => 'bg-secondary text-white',
                        };

                        // Define custom hex colors for a more precise spectrum if preferred
                        $colors = [
                            'pending' => '#ffc107',
                            'pending-approved' => '#0dcaf0',
                            'approve-for-first-visit-in-progress' => '#3a86ff',
                            'approved-for-first-visit' => '#0d6efd',
                            'approve-for-second-visit-in-progress' => '#8338ec',
                            'approved-for-second-visit' => '#6610f2',
                            'document-sigining-in-progress' => '#20c997',
                            'document-siginig-complete' => '#198754',
                            'mapped-to-customer' => '#157347',
                            'rejected' => '#dc3545',
                        ];

                        $color = $colors[$status] ?? '#6c757d';
                        $text = strtoupper(str_replace('-', ' ', $status));

                        return '<span class="badge rounded-pill px-3 py-2" style="background-color: ' . $color . '; color: white; font-size: 0.65rem; letter-spacing: 0.5px;">' . $text . '</span>';
                    })

                    ->addColumn('action', function ($row) {
                        $viewBtn = '<a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill me-1 js-view-product" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="View Details"><i class="bi bi-eye"></i> View</a>';
                        $editBtn = '<a href="javascript:void(0)" class="btn btn-warning btn-sm rounded-pill me-1 js-edit-lead" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="Edit Lead"><i class="bi bi-pencil-square"></i> Edit</a>';
                        $deleteBtn = '<a href="' . route('leads.index', $row->id) . '" class="btn btn-danger btn-sm rounded-pill me-1 js-delete-trigger" data-url="' . route('leads.index', $row->id) . '" data-bs-toggle="tooltip" title="Delete Product"><i class="bi bi-trash"></i></a>';

                        return '<div class="d-flex justify-content-end">' . $viewBtn . $editBtn . $deleteBtn . '</div>';
                    })
                    ->addColumn('status_raw', function ($row) {
                        return $row->status ?? 'pending';
                    })
                    ->addColumn('business_address_01', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_01 ?? '-';
                    })
                    ->addColumn('business_address_02', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_02 ?? '-';
                    })
                    ->addColumn('business_address_03', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_03 ?? '-';
                    })
                    ->rawColumns(['name_with_initials', 'status', 'action'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        return view('pages.Products.ViewProduct');
    }

    public function manageApprovalList(Request $request)
    {
        if ($request->ajax()) {
            try {

                $data = CustomerLead::with(['images', 'businessCategory', 'occupations', 'bankAccounts', 'firstVisit', 'secondVisit', 'agreementSigning', 'comments.uploader'])
                    ->orderBy('id', 'desc');

                return \Yajra\DataTables\Facades\DataTables::of($data)
                    ->addIndexColumn()
                    ->filterColumn('name_with_initials', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('name_with_initials', 'like', "%{$keyword}%")
                                ->orWhere('full_name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('contact_no_01', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('contact_no_01', 'like', "%{$keyword}%")
                                ->orWhere('phone_number', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('postal_city', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('postal_city', 'like', "%{$keyword}%")
                                ->orWhere('address', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('is_visited', function ($query, $keyword) {
                        $query->where('is_visited', $keyword);
                    })
                    ->filter(function ($query) use ($request) {
                        if ($request->has('status') && !empty($request->status)) {
                            $status = $request->status;
                            if (is_string($status) && str_contains($status, ',')) {
                                $status = explode(',', $status);
                            }

                            if (is_array($status)) {
                                $query->whereIn('status', $status);
                            } else {
                                $query->where('status', $status);
                            }
                        }

                        if ($request->has('search') && !empty($request->search['value'])) {
                            $keyword = $request->search['value'];
                            $query->where(function ($q) use ($keyword) {
                                $q->where('id', 'like', "%{$keyword}%")
                                    ->orWhere('full_name', 'like', "%{$keyword}%")
                                    ->orWhere('name_with_initials', 'like', "%{$keyword}%")
                                    ->orWhere('phone_number', 'like', "%{$keyword}%")
                                    ->orWhere('contact_no_01', 'like', "%{$keyword}%")
                                    ->orWhere('new_nic', 'like', "%{$keyword}%")
                                    ->orWhere('customer_code', 'like', "%{$keyword}%")
                                    ->orWhere('city', 'like', "%{$keyword}%")
                                    ->orWhere('postal_city', 'like', "%{$keyword}%");
                            });
                        }

                        if ($request->has('is_visited') && $request->is_visited !== null && $request->is_visited !== '') {
                            $query->where('is_visited', $request->is_visited);
                        }

                        // Filter by Route
                        if ($request->filled('filter_route_id')) {
                            $query->where('route_id', $request->filter_route_id);
                        }

                        // Filter by Collector (via collector_has_route)
                        if ($request->filled('filter_collector_id')) {
                            $collectorRouteIds = \App\Models\CollectorHasRoute::where('collector_id', $request->filter_collector_id)
                                ->pluck('route_id');
                            $query->whereIn('route_id', $collectorRouteIds);
                        }

                        // Filter by Date Range
                        if ($request->filled('filter_start_date')) {
                            $query->whereDate('customer_leads.created_at', '>=', $request->filter_start_date);
                        }
                        if ($request->filled('filter_end_date')) {
                            $query->whereDate('customer_leads.created_at', '<=', $request->filter_end_date);
                        }

                        // Filter by Status (from filter panel)
                        if ($request->filled('filter_status')) {
                            $query->where('customer_leads.status', $request->filter_status);
                        }
                    })
                    ->addColumn('name_with_initials', function ($row) {
                        if (!empty($row->name_with_initials)) {
                            return $row->name_with_initials;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        }

                        $parts = preg_split('/\s+/', $fullName);
                        if (count($parts) > 1) {
                            $lastName = array_pop($parts);
                            $initials = '';
                            foreach ($parts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1)) . '.';
                            }
                            return $initials . ' ' . ucfirst($lastName);
                        }

                        return ucfirst($fullName);
                    })
                    ->addColumn('contact_no_01', function ($row) {
                        if (!empty($row->contact_no_01)) {
                            return $row->contact_no_01;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        } else {
                            return $row->phone_number;
                        }
                    })
                    ->addColumn('contact_no_02', function ($row) {
                        if (!empty($row->contact_no_02)) {
                            return $row->contact_no_02;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('postal_city', function ($row) {
                        if (!empty($row->postal_city)) {
                            return $row->postal_city;
                        } else {
                            return $row->address;
                        }
                    })
                    ->addColumn('route_name', function ($row) {
                        if (!empty($row->route->name)) {
                            return $row->route->name;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('recovery_officer', function ($row) {
                        // 1. Get the list of IDs from the pivot table 📍
                        $collectorIds = \App\Models\CollectorHasRoute::where('route_id', $row->route_id)
                            ->pluck('collector_id');

                        if ($collectorIds->isNotEmpty()) {
                            // 2. Filter the User table directly using those IDs 👤
                            $names = \App\Models\User::whereIn('id', $collectorIds)
                                ->pluck('Full_Name');

                            return $names->implode(', ');
                        }

                        return '-';
                    })
                    ->addColumn('status', function ($row) {
                        $status = $row->status ?? 'pending';
                        $class = match ($status) {
                            'pending' => 'bg-warning text-dark',
                            'pending-approved' => 'bg-info text-white',
                            'approve-for-first-visit-in-progress' => 'bg-primary text-white opacity-75',
                            'approved-for-first-visit' => 'bg-primary text-white',
                            'approve-for-second-visit-in-progress' => 'bg-indigo text-white', // Using indigo if available, otherwise primary
                            'approved-for-second-visit' => 'bg-purple text-white',   // Using purple if available, otherwise secondary
                            'document-sigining-in-progress' => 'bg-teal text-white',
                            'document-siginig-complete' => 'bg-success text-white',
                            'mapped-to-customer' => 'bg-success text-white',
                            'rejected' => 'bg-danger text-white',
                            default => 'bg-secondary text-white',
                        };

                        // Define custom hex colors for a more precise spectrum if preferred
                        $colors = [
                            'pending' => '#ffc107',
                            'pending-approved' => '#0dcaf0',
                            'approve-for-first-visit-in-progress' => '#3a86ff',
                            'approved-for-first-visit' => '#0d6efd',
                            'approve-for-second-visit-in-progress' => '#8338ec',
                            'approved-for-second-visit' => '#6610f2',
                            'document-sigining-in-progress' => '#20c997',
                            'document-siginig-complete' => '#198754',
                            'mapped-to-customer' => '#157347',
                            'rejected' => '#dc3545',
                        ];

                        $color = $colors[$status] ?? '#6c757d';
                        $text = strtoupper(str_replace('-', ' ', $status));

                        return '<span class="badge rounded-pill px-3 py-2" style="background-color: ' . $color . '; color: white; font-size: 0.65rem; letter-spacing: 0.5px;">' . $text . '</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $viewBtn = '<a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill me-1 js-view-product" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="View Details"><i class="bi bi-eye"></i> View</a>';
                        $editBtn = '<a href="javascript:void(0)" class="btn btn-warning btn-sm rounded-pill me-1 js-edit-lead" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="Edit Lead"><i class="bi bi-pencil-square"></i> Edit</a>';
                        $deleteBtn = '<a href="' . route('leads.index', $row->id) . '" class="btn btn-danger btn-sm rounded-pill me-1 js-delete-trigger" data-url="' . route('leads.index', $row->id) . '" data-bs-toggle="tooltip" title="Delete Product"><i class="bi bi-trash"></i></a>';

                        $assignRouteBtn = '';

                        // New Assign Route Button
                        $leadName = addslashes($row->name_with_initials ?? $row->full_name ?? '');
                        $leadInfo = "{$row->id}-{$row->new_nic}-{$leadName}";
                        $assignRouteBtn = '<a href="javascript:void(0)" class="btn btn-success btn-sm rounded-pill js-assign-route" data-id="' . $row->id . '" data-lead-info="' . $leadInfo . '" data-route-id="' . $row->route_id . '" data-bs-toggle="tooltip" title="Assign Route"><i class="bi bi-person-lines-fill"></i> Assign Route</a>';


                        return '<div class="d-flex justify-content-end">' . $viewBtn . $editBtn . $deleteBtn . $assignRouteBtn . '</div>';
                    })
                    ->addColumn('status_raw', function ($row) {
                        return $row->status ?? 'pending';
                    })
                    ->addColumn('business_address_01', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_01 ?? '-';
                    })
                    ->addColumn('business_address_02', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_02 ?? '-';
                    })
                    ->addColumn('business_address_03', function ($row) {
                        $business = $row->occupations->firstWhere('type', 'Own Business');
                        return $business->business_address_03 ?? '-';
                    })
                    ->addColumn('lead_officer_for_lead_operation', function ($row) {
                        return $row->collectorAssignment->collector->Full_Name ?? '-';
                    })
                    ->addColumn('route_for_lead_operation', function ($row) {
                        return $row->collectorAssignment->route->name ?? '-';
                    })
                    ->rawColumns(['name_with_initials', 'status', 'action'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        return view('pages.Products.ViewProduct');
    }

    public function firstVisitApprovalList(Request $request)
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            }

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', 6)->get();

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // Fetch Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.firstVisit', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }



    public function secondVisitApprovalList(Request $request)
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', 6)->get();

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // Fetch Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.firstVisit', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function rejectedLeadList(Request $request)
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            }

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', 6)->get();

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // Fetch Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.firstVisit', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function manageLeadList(Request $request)
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            }

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', session('branch_id'))->get();
            // dd($routes);

            // Fetch collectors (users assigned to any route)
            $collectorIds = \App\Models\CollectorHasRoute::pluck('collector_id')->unique();
            $collectors = \App\Models\User::whereIn('id', $collectorIds)->get(['id', 'Full_Name']);

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // Fetch Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.manageLeads', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes', 'collectors'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }



    public function agreementSigningApprovalList(Request $request)
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            }

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', 6)->get();

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // Fetch Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.firstVisit', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function agreementSigningApprovalListData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = CustomerLead::with(['images', 'businessCategory', 'occupations', 'bankAccounts', 'firstVisit', 'secondVisit', 'agreementSigning', 'comments.uploader'])->latest();

                return \Yajra\DataTables\Facades\DataTables::of($data)
                    ->addIndexColumn()
                    ->filterColumn('name_with_initials', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('name_with_initials', 'like', "%{$keyword}%")
                                ->orWhere('full_name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('contact_no_01', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('contact_no_01', 'like', "%{$keyword}%")
                                ->orWhere('phone_number', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('postal_city', function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('postal_city', 'like', "%{$keyword}%")
                                ->orWhere('address', 'like', "%{$keyword}%");
                        });
                    })
                    ->filter(function ($query) use ($request) {
                        if ($request->has('search') && !empty($request->search['value'])) {
                            $keyword = $request->search['value'];
                            $query->where(function ($q) use ($keyword) {
                                $q->where('id', 'like', "%{$keyword}%")
                                    ->orWhere('full_name', 'like', "%{$keyword}%")
                                    ->orWhere('name_with_initials', 'like', "%{$keyword}%")
                                    ->orWhere('phone_number', 'like', "%{$keyword}%")
                                    ->orWhere('contact_no_01', 'like', "%{$keyword}%")
                                    ->orWhere('new_nic', 'like', "%{$keyword}%")
                                    ->orWhere('customer_code', 'like', "%{$keyword}%")
                                    ->orWhere('city', 'like', "%{$keyword}%")
                                    ->orWhere('postal_city', 'like', "%{$keyword}%");
                            });
                        }
                    })
                    ->addColumn('name_with_initials', function ($row) {
                        if (!empty($row->name_with_initials)) {
                            return $row->name_with_initials;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        }

                        $parts = preg_split('/\s+/', $fullName);
                        if (count($parts) > 1) {
                            $lastName = array_pop($parts);
                            $initials = '';
                            foreach ($parts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1)) . '.';
                            }
                            return $initials . ' ' . ucfirst($lastName);
                        }

                        return ucfirst($fullName);
                    })
                    ->addColumn('contact_no_01', function ($row) {
                        if (!empty($row->contact_no_01)) {
                            return $row->contact_no_01;
                        }

                        $fullName = trim($row->full_name ?? '');
                        if (empty($fullName)) {
                            return '-';
                        } else {
                            return $row->phone_number;
                        }
                    })
                    ->addColumn('contact_no_02', function ($row) {
                        if (!empty($row->contact_no_02)) {
                            return $row->contact_no_02;
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('postal_city', function ($row) {
                        if (!empty($row->postal_city)) {
                            return $row->postal_city;
                        } else {
                            return $row->address;
                        }
                    })
                    ->addColumn('status', function ($row) {
                        $status = $row->status ?? 'pending';
                        $class = match ($status) {
                            'pending' => 'bg-warning text-dark',
                            'pending-approved' => 'bg-info text-white',
                            'approve-for-first-visit-in-progress' => 'bg-primary text-white opacity-75',
                            'approved-for-first-visit' => 'bg-primary text-white',
                            'approve-for-second-visit-in-progress' => 'bg-indigo text-white', // Using indigo if available, otherwise primary
                            'approved-for-second-visit' => 'bg-purple text-white',   // Using purple if available, otherwise secondary
                            'document-sigining-in-progress' => 'bg-teal text-white',
                            'document-siginig-complete' => 'bg-success text-white',
                            'mapped-to-customer' => 'bg-success text-white',
                            'rejected' => 'bg-danger text-white',
                            default => 'bg-secondary text-white',
                        };

                        // Define custom hex colors for a more precise spectrum if preferred
                        $colors = [
                            'pending' => '#ffc107',
                            'pending-approved' => '#0dcaf0',
                            'approve-for-first-visit-in-progress' => '#3a86ff',
                            'approved-for-first-visit' => '#0d6efd',
                            'approve-for-second-visit-in-progress' => '#8338ec',
                            'approved-for-second-visit' => '#6610f2',
                            'document-sigining-in-progress' => '#20c997',
                            'document-siginig-complete' => '#198754',
                            'mapped-to-customer' => '#157347',
                            'rejected' => '#dc3545',
                        ];

                        $color = $colors[$status] ?? '#6c757d';
                        $text = strtoupper(str_replace('-', ' ', $status));

                        return '<span class="badge rounded-pill px-3 py-2" style="background-color: ' . $color . '; color: white; font-size: 0.65rem; letter-spacing: 0.5px;">' . $text . '</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $viewBtn = '<a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill me-1 js-view-product" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="View Details"><i class="bi bi-eye"></i> View</a>';
                        $editBtn = '<a href="javascript:void(0)" class="btn btn-warning btn-sm rounded-pill me-1 js-edit-lead" data-id="' . $row->id . '" data-bs-toggle="tooltip" title="Edit Lead"><i class="bi bi-pencil-square"></i> Edit</a>';
                        $deleteBtn = '<a href="' . route('leads.index', $row->id) . '" class="btn btn-danger btn-sm rounded-pill js-delete-trigger" data-url="' . route('leads.index', $row->id) . '" data-bs-toggle="tooltip" title="Delete Product"><i class="bi bi-trash"></i></a>';
                        return '<div class="d-flex justify-content-end">' . $viewBtn . $editBtn . $deleteBtn . '</div>';
                    })
                    ->addColumn('status_raw', function ($row) {
                        return $row->status ?? 'pending';
                    })
                    ->rawColumns(['name_with_initials', 'status', 'action'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        return view('pages.Products.ViewProduct');
    }

    public function getFormData(Request $request)
    {
        try {
            //code...
            $branchId = session('branch_id');

            //            dd($branchId,AppSettings::pluck('value', 'key'));
            $settings = \Illuminate\Support\Facades\Cache::remember('app_settings_branch_' . $branchId, 60 * 60 * 24, function () {
                return AppSettings::first()->pluck('value', 'key')->toArray();
            });

            // Merge company settings for customer_no_format_type and customer_no_format
            $company = \Illuminate\Support\Facades\DB::table('company')->where('branch_id', $branchId)->first();
            if ($company) {
                $settings['customer_no_format_type'] = $company->customer_num_type;
                $settings['customer_no_format'] = $company->customer_format;
            }
            // dd($settings,$company->customer_format);

            // Cache Routes for this branch for 24 hours
            $routes = \Illuminate\Support\Facades\Cache::remember('routes_branch_' . $branchId, 60 * 60 * 24, function () use ($branchId) {
                return Route::where('branch_id', $branchId)->get();
            });

            $branchCode = '00';
            $branchData = user_data('branches');

            if ($branchData && is_array($branchData)) {
                $currentBranch = collect($branchData)->firstWhere('idBranch', $branchId);
                if ($currentBranch) {
                    $rawCode = $currentBranch['Branch_Code'] ?? '';
                    // Extract the suffix after the last hyphen if present (e.g., '4-B01' -> 'B01')
                    $parts = explode('-', $rawCode);
                    $branchCode = count($parts) > 1 ? end($parts) : $rawCode;

                    // Fallback to padded ID if code is empty/invalid
                    if (!$branchCode) {
                        $branchCode = str_pad($currentBranch['idBranch'], 2, '0', STR_PAD_LEFT);
                    }
                }
            }

            $customer_max = CustomerLead::max('id') + 1;
            $formatted_customer_max = str_pad($customer_max, 5, '0', STR_PAD_LEFT);

            $data = [
                'settings' => $settings,
                'routes' => $routes,
                'next_customer_id' => $formatted_customer_max,
                'branch_code' => $branchCode,
            ];

            // If 'id' is passed, fetch customer data for edit mode
            if ($request->has('id')) {
                $customer = CustomerLead::find($request->id);
                if ($customer) {
                    $data['customer'] = $customer;
                }
            }

            return response()->json($data);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function getDocumentTypes()
    {
        $documentTypes = SettingsDocumentType::all();
        return response()->json($documentTypes);
    }

    /**
     * List leads that are waiting for approval.
     *
     * This shows only leads that are still in "pending" status.
     * The view uses jQuery DataTables to render the table.
     */
    public function approvalIndex()
    {
        return view('pages.leads.approvals');
    }

    public function approvalIndex2()
    {
        try {
            $leads = CustomerLead::with(['images', 'businessCategory'])->where('status', 'pending-approved')->get();
            $businessCategories = BusinessCategory::all();

            // Get image types from app_settings
            $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
            $imageTypes = [];

            if ($imageTypesSetting) {
                $decoded = json_decode($imageTypesSetting, true);
                $imageTypes = is_array($decoded) ? $decoded : [];
            }

            // Get Agreement Image Types
            $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
            $agreementImageTypes = [];

            if ($agreementImageTypesSetting) {
                $decodedAgreement = json_decode($agreementImageTypesSetting, true);
                $agreementImageTypes = is_array($decodedAgreement) ? $decodedAgreement : [];
            }

            // Get Guardian Image Types
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            $guardianImageTypes = [];
            if ($guardianImageTypesSetting) {
                $decodedGuardian = json_decode($guardianImageTypesSetting, true);
                $guardianImageTypes = is_array($decodedGuardian) ? $decodedGuardian : [];
            }

            // Get Guarantor Image Types
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            $guarantorImageTypes = [];
            if ($guarantorImageTypesSetting) {
                $decodedGuarantor = json_decode($guarantorImageTypesSetting, true);
                $guarantorImageTypes = is_array($decodedGuarantor) ? $decodedGuarantor : [];
            }

            // $routes = Route::where('branch_id', session('branch_id'))->get();
            $routes = Route::where('branch_id', 6)->get();

            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
                $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
                return $json ? json_decode($json, true) : [];
            });

            // Fetch Document Types from the dedicated SettingsDocumentType model
            $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

            // Fetch general App Settings (single row pattern)
            $appSettings = AppSettings::first();
            $jobSettings = []; // Occupation settings are now managed differently if needed

            // Fetch Banks (Server-Side)
            $banks = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $banks = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                // Log error or ignore
                \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
            }

            return view('pages.leads.approvals2', compact('leads', 'imageTypes', 'businessCategories', 'agreementImageTypes', 'documentTypes', 'guardianImageTypes', 'guarantorImageTypes', 'provinces', 'banks', 'jobSettings', 'routes'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * JSON data source for the leads approval DataTable.
     */
    public function approvalData(Request $request)
    {
        $leads = CustomerLead::where('status', 'pending')
            ->orderByDesc('created_at_lead')
            ->get();

        $data = $leads->map(function (CustomerLead $lead) {
            return [
                'id' => $lead->id,
                'full_name' => $lead->full_name,
                'phone_number' => $lead->phone_number,
                'email' => $lead->email,
                'type' => $lead->type,
                'periods' => $lead->periods,
                'status' => $lead->status,
                'address' => $lead->address,
                'latitude' => $lead->latitude,
                'longitude' => $lead->longitude,
                'created_at' => optional($lead->created_at_lead)->format('Y-m-d H:i'),
                'route_name' => optional($lead->route)->name,
                'source' => $lead->source,
                'district' => $lead->district,
                'city' => $lead->city,
            ];
        })->values();

        return response()->json([
            'data' => $data,
        ]);
    }

    /**
     * Handle form submission and return JSON response for AJAX
     */
    public function create()
    {
        // Get image types from app_settings
        $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
        $imageTypes = $imageTypesSetting ? json_decode($imageTypesSetting, true) : [];

        $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
        $guardianImageTypes = $guardianImageTypesSetting ? json_decode($guardianImageTypesSetting, true) : [];

        $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
        $guarantorImageTypes = $guarantorImageTypesSetting ? json_decode($guarantorImageTypesSetting, true) : [];

        $businessCategories = BusinessCategory::all();

        return view('pages.leads.create', compact('imageTypes', 'guardianImageTypes', 'guarantorImageTypes', 'businessCategories'));
    }

    public function agreement_index()
    {
        $leads = CustomerLead::where('status', 'pending-approved')->where('is_visited', '!=', 0)->get();
        $agreementImageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
        $agreementImageTypes = $agreementImageTypesSetting ? json_decode($agreementImageTypesSetting, true) : [];

        // Fetch all users for the filter dropdown
        $users = \App\Models\User::all();

        return view('pages.leads.agreements', compact('agreementImageTypes', 'users', 'leads'));
    }

    public function agreementData(Request $request)
    {
        $leads = CustomerLead::with(['route', 'creator'])
            ->where('status', 'pending-approved')
            ->where('is_visited', '!=', 0)
            ->orderByDesc('created_at_lead');

        // Filter by Created By if provided
        if ($request->has('created_by') && $request->created_by != '') {
            $leads->where('created_by', $request->created_by);
        }

        return \Yajra\DataTables\Facades\DataTables::of($leads)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                // Determine CSS class based on status
                $btnClass = 'btn-outline-primary';

                return '<button class="btn btn-sm ' . $btnClass . ' rounded-pill fw-bold" onclick="selectLead(' . $row->id . ')">
                            <i class="bi bi-shield-check me-1"></i> Agreement Sign
                        </button>';
            })
            ->addColumn('created_by_name', function ($row) {
                return $row->creator ? $row->creator->Full_Name : '-';
            })
            ->rawColumns(['action'])
            ->make(true);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerLeadRequest $request)
    {
        // dd($request->all());
        // try {
        //     DB::beginTransaction();

        //     $data = $request->validated();
        //     $data['branch_id'] = session('branch_id');
        //     $data['contact_no'] = $data['contact_no_01'];

        //     $userId = user_data('idUser');
        //     $data['created_by'] = $userId;
        //     $data['updated_by'] = $userId;

        //     // Generate/Normalize NICs matches
        //     $nicData = $this->resolveNics($data['new_nic'] ?? '');
        //     $data['new_nic'] = $nicData['new_nic'] ?? $data['new_nic'];
        //     $data['old_nic'] = $nicData['old_nic'];

        //     // --- Account Center Integration ---
        //     $accountCenterService = new AccountCenterService();
        //     $companyData = user_data('company');
        //     $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;

        //     // 1. Check Approval Process
        //     $approvalCheck = $accountCenterService->checkApprovalProcess(
        //         $companyId,
        //         "CUSTOMER CREATE",
        //         "microfinance"
        //     );

        //     $needsApproval = false;

        //     if (isset($approvalCheck['success']) && $approvalCheck['success'] && !empty($approvalCheck['approvalProcess'])) {
        //         $needsApproval = true;
        //     }

        //     // Prepare payload (No local ID yet)

        //     if ($needsApproval) {
        //         $payload = $this->prepareAccountCenterPayload($data, $userId);
        //         // APPROVAL FLOW: Send to AC Universal Endpoint
        //         $approvalPayload = [
        //             'companyId' => (int) $companyId,
        //             'branchId' => (int) session('branch_id'),
        //             'userId' => (int) $userId,
        //             'asipiyaSoftware' => 'microfinance',
        //             'approvalName' => "CUSTOMER CREATE",
        //             'description' => "Customer Creation Request for: " . ($data['full_name'] ?? '-'),
        //             'data' => array_merge($payload['data'] ?? [], [
        //                 'companyId' => (int) $companyId,
        //                 'branchId' => (int) session('branch_id'),
        //                 'asipiyaSoftware' => "microfinance",
        //             ])
        //         ];

        //         $response = $accountCenterService->submitApprovalRequest($approvalPayload);

        //         if (isset($response['success']) && $response['success']) {
        //             DB::commit();
        //             return response()->json([
        //                 'success' => true,
        //                 'requiresApproval' => true,
        //                 'message' => 'Customer creation pending approval.',
        //                 'data' => $response
        //             ]);
        //         } else {
        //             throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
        //         }
        //     } else {
        //         // DIRECT FLOW (No Approval needed):
        //         // Send to AC immediate creation

        //         if (true) {
        //             // Created in AC. Now create locally.
        //             // Or if response structure differs, might need adjustment. Assuming standard structure.
        //             // If AC returns the created object, we might read from it. 
        //             // But we have $data from request which is valid.

        //             $customer = Customer::create($data);
        //             $payload = $this->prepareAccountCenterPayload($data, $customer->id);
        //             $response = $accountCenterService->createCustomer($payload, $customer->id);

        //             if (isset($response['success']) && $response['success']) {
        //                 $accCenterId = $response['accountCenterCusId'] ?? $response['customerId'] ?? null;
        //                 if ($accCenterId) {
        //                     $customer->update(['acc_center_cus_id' => $accCenterId]);
        //                 }
        //             } else {
        //                 DB::rollBack();
        //                 return response()->json([
        //                     'success' => false,
        //                     'alert' => true,
        //                     'message' => $response['message'] ?? 'Failed to create customer in Account Center.'
        //                 ]);
        //             }

        //             // Log Customer Creation
        //             CustomerLog::create([
        //                 'customer_id' => $customer->id,
        //                 'action_date' => now(),
        //                 'type' => 'create',
        //                 'type_id' => $customer->id,
        //                 'description' => 'Customer created.'
        //             ]);

        //             activity()
        //                 ->performedOn($customer)
        //                 ->withProperties($data)
        //                 ->log('Customer created.');

        //             // Note: We don't need to sync BACK to AC because we just came from AC.
        //             // Unless we need to send the Local ID back?
        //             // Usually AC tracks the "External ID" (isMicrofinanceUserId).
        //             // Since we sent null, AC doesn't know our ID. 
        //             // We might need to update AC with our new ID?
        //             // For now, let's assume one-way flow is sufficient or AC relies on its own ID.

        //             DB::commit();
        //             return response()->json([
        //                 'success' => true,
        //                 'id' => $customer->id,
        //                 'message' => 'Customer created successfully.',
        //                 'sync_status' => $response
        //             ]);
        //         } else {
        //             throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
        //         }
        //     }
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     Log::error('Customer Store Error: ' . $e->getMessage());
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Failed to create customer: ' . $e->getMessage()
        //     ], 500);
        // }

        DB::beginTransaction();
        try {
            // dd($request->all());
            // Get validated data from request
            $data = $request->validated();

            if (isset($data['dob']) && !empty($data['dob'])) {
                $data['dob'] = \Carbon\Carbon::parse($data['dob'])->format('Y-m-d');
            }

            // Map fields to match db schema
            $data['periods'] = $data['period'] ?? 'no periods mentioned';
            $data['phone_number'] = $data['lan_number'] ?? null;
            $data['notes'] = $data['note'] ?? null;

            // Add additional fields
            $data['created_at_lead'] = now();
            $data['created_by'] = session('userid', 1);
            // $data['loan_amount'] = 10000;

            // Create the lead using create method
            $lead = CustomerLead::create($data);

            // Handle customer_photo upload
            if ($request->hasFile('customer_photo')) {
                $directory = 'customer_photos';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }
                $file = $request->file('customer_photo');
                $path = Storage::disk('public')->putFile($directory, $file);

                $lead->customer_photo = $path;
                $lead->save();
            }

            $lead->logActivity('created', 'Lead created successfully', ['attributes' => $lead->toArray()]);

            // Process occupations
            if ($request->has('occupations')) {
                foreach ($request->input('occupations', []) as $occuData) {
                    $occuData['lead_id'] = $lead->id;
                    $occuData['owns_bank_account'] = $occuData['owns_bank_account'] ?? 0;
                    \App\Models\LeadOccupation::create($occuData);
                }
            }

            // Process bank accounts
            if ($request->has('customerBankAccounts')) {
                foreach ($request->input('customerBankAccounts', []) as $bankData) {
                    $bankData['lead_id'] = $lead->id;
                    \App\Models\LeadBankAccount::create($bankData);
                }
            }

            // Process customer documents from form array
            if ($request->has('customerDocuments')) {
                Log::info('has customer documerns');

                $directory = 'lead_images';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }

                $imageLat = $request->input('latitude');
                $imageLng = $request->input('longitude');
                $customerDocuments = $request->input('customerDocuments', []);

                foreach ($customerDocuments as $docKey => $doc) {
                    if (isset($doc['name']) && $request->hasFile("customerDocuments.{$docKey}.file")) {
                        $file = $request->file("customerDocuments.{$docKey}.file");
                        $path = Storage::disk('public')->putFile($directory, $file);

                        LeadHasImages::create([
                            'lead_id' => $lead->id,
                            'image_path' => $path,
                            'image_type' => 'Lead Creation - ' . $doc['name'],
                            'latitude' => $imageLat,
                            'longitude' => $imageLng,
                        ]);
                    }
                }
            }

            // Process Guardian Images
            $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
            if ($guardianImageTypesSetting) {
                $guardianImageTypes = json_decode($guardianImageTypesSetting, true);
                if (is_array($guardianImageTypes) && count($guardianImageTypes) > 0) {
                    // Ensure directory exists
                    $directory = 'guardian_images';
                    if (!Storage::disk('public')->exists($directory)) {
                        Storage::disk('public')->makeDirectory($directory);
                    }

                    foreach ($guardianImageTypes as $imageType) {
                        $fieldName = 'image_' . str_replace(' ', '_', strtolower($imageType['name']));
                        $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);

                        if ($request->hasFile($fieldName)) {
                            $files = $request->file($fieldName);
                            if (!is_array($files))
                                $files = [$files];

                            $imageLat = $request->input($fieldName . '_latitude');
                            $imageLng = $request->input($fieldName . '_longitude');

                            foreach ($files as $file) {
                                $path = Storage::disk('public')->putFile($directory, $file);
                                LeadHasImages::create([
                                    'lead_id' => $lead->id,
                                    'image_path' => $path,
                                    'image_type' => 'Lead Creation - Guardian ' . $imageType['name'],
                                    'latitude' => $imageLat,
                                    'longitude' => $imageLng,
                                ]);
                            }
                        }
                    }
                }
            }

            // Process Guarantor Images
            $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
            if ($guarantorImageTypesSetting) {
                $guarantorImageTypes = json_decode($guarantorImageTypesSetting, true);
                if (is_array($guarantorImageTypes) && count($guarantorImageTypes) > 0) {
                    // Ensure directory exists
                    $directory = 'guarantor_images';
                    if (!Storage::disk('public')->exists($directory)) {
                        Storage::disk('public')->makeDirectory($directory);
                    }

                    foreach ($guarantorImageTypes as $imageType) {
                        $fieldName = 'image_' . str_replace(' ', '_', strtolower($imageType['name']));
                        $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);

                        if ($request->hasFile($fieldName)) {
                            $files = $request->file($fieldName);
                            if (!is_array($files))
                                $files = [$files];

                            $imageLat = $request->input($fieldName . '_latitude');
                            $imageLng = $request->input($fieldName . '_longitude');

                            foreach ($files as $file) {
                                $path = Storage::disk('public')->putFile($directory, $file);
                                LeadHasImages::create([
                                    'lead_id' => $lead->id,
                                    'image_path' => $path,
                                    'image_type' => 'Lead Creation - Guarantor ' . $imageType['name'],
                                    'latitude' => $imageLat,
                                    'longitude' => $imageLng,
                                ]);
                            }
                        }
                    }
                }
            }

            DB::commit();

            $store_lead = CustomerLead::where('id', $lead->id)->with('occupations')->first();
            $lead_occupation = LeadOccupation::where('lead_id', $lead->id)->first();
            $bank_account = LeadBankAccount::where('lead_id', $lead->id)->first();
            // dd($store_lead, $lead_occupation,$bank_account);
            return response()->json([
                'success' => true,
                'message' => 'Lead saved successfully',
                'lead_id' => $lead->id,
                'store_lead' => $store_lead
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to save lead: ' . $e->getMessage()
            ], 500);
        }
    }

    public function previewCustomerNumber(Request $request)
    {
        $settings = AppSettings::first();
        $customer_max = CustomerLead::max('id') + 1;
        $formatted_customer_id = str_pad($customer_max, 5, '0', STR_PAD_LEFT);
        $format = $settings?->customer_no_format ?? 'CUS-@Auto_ID@';

        $newnum = str_replace(
            ['@Center_No@', '@Group_No@', '@Customize_No@', '@Auto_ID@', '@Branch_No@', '@Root@', '@Center_Cus_Count@'],
            ['C000', 'G000', $request->input('custom_val', 'Customize No'), $formatted_customer_id, '@Branch_No@', '@Root@', 'CenterCustomerCount'],
            $format
        );
        return response()->json(['formatted_number' => $newnum]);
    }

    /**
     * Display a single lead with full details and images.
     */
    public function show($customerLead)
    {
        $customerLead = CustomerLead::findOrFail($customerLead);
        $lead = $customerLead->load(['images', 'businessCategory', 'occupations', 'bankAccounts', 'firstVisit', 'secondVisit', 'agreementSigning', 'comments.uploader']);
        $images = $lead->images;

        return view('pages.leads.show', compact('lead', 'images'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerLead $lead)
    {
        // Get image types from app_settings
        $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');
        $imageTypes = $imageTypesSetting ? json_decode($imageTypesSetting, true) : [];

        $guardianImageTypesSetting = AppSettings::where('key', 'guardian_image_types')->value('value');
        $guardianImageTypes = $guardianImageTypesSetting ? json_decode($guardianImageTypesSetting, true) : [];

        $guarantorImageTypesSetting = AppSettings::where('key', 'guarantor_image_types')->value('value');
        $guarantorImageTypes = $guarantorImageTypesSetting ? json_decode($guarantorImageTypesSetting, true) : [];

        $businessCategories = BusinessCategory::all();
        $businessCategories = BusinessCategory::all();
        $routes = \App\Models\Route::with('officer')->get();

        if ($lead->source !== 'recovery-officer') {
            return view('pages.leads.edit_online', compact('lead', 'imageTypes', 'guardianImageTypes', 'guarantorImageTypes', 'businessCategories', 'routes'));
        }

        // Pass the lead ID to the view so JS can fetch data
        return view('pages.leads.edit', compact('lead', 'imageTypes', 'guardianImageTypes', 'guarantorImageTypes', 'businessCategories', 'routes'));
    }

    /**
     * Get Lead Data for Edit (AJAX)
     */
    public function getLeadData(CustomerLead $lead)
    {
        $lead->load(['images', 'businessCategory', 'occupations', 'bankAccounts', 'firstVisit', 'secondVisit', 'agreementSigning', 'comments.uploader']);
        return response()->json([
            'success' => true,
            'lead' => $lead,
            'images' => $lead->images->groupBy('image_type')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerLeadRequest $request, CustomerLead $lead)
    {

        DB::beginTransaction();
        try {
            $data = $request->validated();

            if (isset($data['dob']) && !empty($data['dob'])) {
                $data['dob'] = \Carbon\Carbon::parse($data['dob'])->format('Y-m-d');
            }

            // Map fields to match db schema
            $data['phone_number'] = $data['contact_no_01'] ?? ($data['lan_number'] ?? null);
            $data['notes'] = $data['note'] ?? null;

            $lead->fill($data);

            // Handle customer_photo update
            if ($request->hasFile('customer_photo')) {
                $directory = 'customer_photos';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }
                $file = $request->file('customer_photo');
                $path = Storage::disk('public')->putFile($directory, $file);

                $lead->customer_photo = $path;
            }

            // Calculate changes for standard logging
            $logProperties = [];
            if ($lead->isDirty()) {
                $dirty = $lead->getDirty();
                $original = array_intersect_key($lead->getOriginal(), $dirty);

                $logProperties['attributes'] = $dirty;
                $logProperties['old'] = $original;
            }

            // Set main city from postal_city if not already set
            if (empty($lead->city)) {
                $lead->city = $request->input('postal_city');
            }
            $lead->save(); // Use save instead of update to persist the filled data

            // Process occupations
            if ($request->has('occupations')) {
                \App\Models\LeadOccupation::where('lead_id', $lead->id)->delete();
                foreach ($request->input('occupations', []) as $occuData) {
                    $occuData['lead_id'] = $lead->id;
                    $occuData['owns_bank_account'] = $occuData['owns_bank_account'] ?? 0;
                    \App\Models\LeadOccupation::create($occuData);
                }
            }

            // Process bank accounts
            if ($request->has('bank_accounts')) {
                \App\Models\LeadBankAccount::where('lead_id', $lead->id)->delete();
                foreach ($request->input('bank_accounts', []) as $bankData) {
                    $bankData['lead_id'] = $lead->id;
                    // Map account_no from payload to account_number in database
                    if (isset($bankData['account_no'])) {
                        $bankData['account_number'] = $bankData['account_no'];
                        unset($bankData['account_no']);
                    }
                    \App\Models\LeadBankAccount::create($bankData);
                }
            }

            // Process deleted images
            if ($request->has('deleted_image_ids')) {
                $deletedIds = $request->input('deleted_image_ids');
                if (is_array($deletedIds) && count($deletedIds) > 0) {
                    LeadHasImages::whereIn('id', $deletedIds)
                        ->where('lead_id', $lead->id)
                        ->delete();
                }
            }

            // Process customer documents from form array
            $imageUpdates = [];
            if ($request->has('customerDocuments')) {
                $directory = 'lead_images';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }

                $imageLat = $request->input('latitude');
                $imageLng = $request->input('longitude');
                $customerDocuments = $request->input('customerDocuments', []);

                foreach ($customerDocuments as $docKey => $doc) {
                    if (isset($doc['name']) && $request->hasFile("customerDocuments.{$docKey}.file")) {
                        $file = $request->file("customerDocuments.{$docKey}.file");
                        $path = Storage::disk('public')->putFile($directory, $file);

                        LeadHasImages::create([
                            'lead_id' => $lead->id,
                            'image_path' => $path,
                            'image_type' => 'Lead Creation - ' . $doc['name'],
                            'latitude' => $imageLat,
                            'longitude' => $imageLng,
                        ]);

                        $imageUpdates[] = $doc['name'];
                    }
                }
            }

            if (!empty($logProperties) || !empty($imageUpdates)) {
                if (!empty($imageUpdates)) {
                    $logProperties['updated_images'] = $imageUpdates;
                }

                $description = 'Lead updated';
                if (!empty($imageUpdates)) {
                    $description .= ' (Images: ' . implode(', ', $imageUpdates) . ')';
                }

                $lead->logActivity('updated', $description, $logProperties);
            }

            // Sync First Visit
            $firstVisitData = [
                'first_visit_handed_over_document' => $request->first_visit_handed_over_document,
                'first_visit_sheduled_date' => $request->first_visit_sheduled_date,
                'first_visit_visited_date' => $request->first_visit_visited_date,
                'first_visit_latitude' => $request->first_visit_latitude,
                'first_visit_longitude' => $request->first_visit_longitude,
                'location_mismatch_status' => $request->location_mismatch_status,
                'first_visit_visited' => $request->first_visit_visited == '1' || $request->first_visit_visited === true ? 1 : 0,
            ];
            CustomerLeadFirstVisit::updateOrCreate(['customer_lead_id' => $lead->id], $firstVisitData);

            // Sync Second Visit
            $secondVisitData = [
                'second_visit_location' => $request->second_visit_location,
                'comment' => $request->second_visit_comment,
                'approve_amount' => $request->second_visit_approve_amount,
                'customer_stock_value' => $request->second_visit_stock_value,
                'second_visit_visited_date' => $request->second_visit_visited_date,
                'second_visit_aprroval_status' => $request->second_visit_approval_status,
            ];
            CustomerLeadSecondVisit::updateOrCreate(['customer_lead_id' => $lead->id], $secondVisitData);

            // Sync Agreement Signing
            $agreementData = [
                'agreement_signing_date' => $request->agreement_signing_date,
                'location' => $request->agreement_location,
                'comment' => $request->agreement_comment,
            ];
            CustomerLeadAgreementSigning::updateOrCreate(['customer_lead_id' => $lead->id], $agreementData);

            DB::commit();

            $store_lead = CustomerLead::where('id', $lead->id)->with('occupations')->first();
            $lead_occupation = LeadOccupation::where('lead_id', $lead->id)->first();
            $bank_account = LeadBankAccount::where('lead_id', $lead->id)->first();
            // dd($store_lead, $lead_occupation, $bank_account);

            return response()->json([
                'success' => true,
                'message' => 'Lead updated successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update lead: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addComment(Request $request, CustomerLead $lead)
    {
        $request->validate([
            'text' => 'required|string|max:1000',
            'stage' => 'nullable|string|max:50',
        ]);

        $comment = CustomerLeadHasComment::create([
            'customer_lead_id' => $lead->id,
            'uploaded_user' => session('userid') ?? \Illuminate\Support\Facades\Auth::id(),
            'text' => $request->text,
            'stage' => $request->stage ?? 'general',
        ]);

        $lead->logActivity('commented', 'New comment added: ' . substr($request->text, 0, 50) . '...');

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'comment' => $comment->load('uploader'),
        ]);
    }

    private function processImageUpdates($request, $lead, $settingKey, $directory)
    {
        $updatedImages = [];
        $setting = AppSettings::where('key', $settingKey)->value('value');
        if ($setting) {
            $types = json_decode($setting, true);
            if (is_array($types)) {
                foreach ($types as $type) {
                    $fieldName = 'image_' . str_replace(' ', '_', strtolower($type['name']));
                    $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);

                    if ($request->hasFile($fieldName)) {
                        $files = $request->file($fieldName);
                        if (!is_array($files))
                            $files = [$files];

                        $imageLat = $request->input($fieldName . '_latitude');
                        $imageLng = $request->input($fieldName . '_longitude');

                        // NOTE: We do NOT delete old images. We append new ones.
                        // LeadHasImages::where('lead_id', $lead->id)->where('image_type', $type['name'])->delete();

                        foreach ($files as $file) {
                            $path = Storage::disk('public')->putFile($directory, $file);
                            LeadHasImages::create([
                                'lead_id' => $lead->id,
                                'image_path' => $path,
                                'image_type' => $type['name'],
                                'latitude' => $imageLat,
                                'longitude' => $imageLng,
                            ]);
                        }

                        $updatedImages[] = $type['name'];
                    }
                }
            }
        }
        return $updatedImages;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerLead $customerLead)
    {
        //
    }

    /**
     * Approve a lead after verifying that it has a valid location.
     */
    public function approve(Request $request, CustomerLead $lead)
    {
        // Require location before approval
        if (empty($lead->latitude) || empty($lead->longitude)) {
            return response()->json([
                'success' => false,
                'message' => 'Lead location is missing. Capture latitude and longitude before approval.',
            ], 422);
        }

        $lead->status = 'pending-approved';
        $lead->updated_by = session('userid', 1);
        $lead->save();

        $lead->logActivity('approved', 'Lead approved');

        return response()->json([
            'success' => true,
            'message' => 'Lead approved successfully.',
        ]);
    }

    /**
     * Update lead approval status (First/Second visit).
     */
    public function updateApprovalStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:customer_leads,id',
            'status' => 'required|string',
        ]);

        $lead = CustomerLead::find($request->id);
        if (!$lead) {
            return response()->json(['success' => false, 'message' => 'Lead not found.'], 404);
        }

        $newStatus = $request->status;
        $statusMessage = '';

        switch ($newStatus) {
            case 'approved for first visit':
                $lead->status = 'approved for first visit';
                $statusMessage = 'Approved for First Visit';
                break;
            case 'approval for first visit in progress':
                $lead->status = 'approval for first visit in progress';
                $statusMessage = 'Approval for First Visit In Progress';
                break;
            case 'approval for second visit in progress':
                $lead->status = 'approval for second visit in progress';
                $statusMessage = 'Approval for Second Visit In Progress';
                break;
            case 'approve for second visit':
                $lead->status = 'approve for second visit';
                $statusMessage = 'Approve for Second Visit';
                break;
            default:
                $lead->status = $newStatus;
                $statusMessage = ucfirst($newStatus);
                break;
        }

        $lead->updated_by = session('userid', 1);
        $lead->save();

        $lead->logActivity('status_updated', "Lead status updated to: {$statusMessage}");

        return response()->json([
            'success' => true,
            'message' => "Lead status updated to {$statusMessage} successfully.",
        ]);
    }

    /**
     * Show the Verify Action Page (Dropdown + Form).
     */
    public function verifyActionPage()
    {
        // Get leads that are approved but NOT visited yet
        $leads = CustomerLead::where('status', 'pending-approved')
            ->where('is_visited', 0) // Only unvisited
            ->orderBy('full_name')
            ->get();

        return view('pages.leads.verify_action', compact('leads'));
    }

    /**
     * Show the Verified Leads List Page (Table).
     */
    public function verifiedListPage()
    {
        return view('pages.leads.verified_list');
    }

    /**
     * JSON data for verify action table (leads pending verification).
     */
    public function verifyData(Request $request)
    {
        $leads = CustomerLead::where('status', 'pending-approved')
            ->where('is_visited', 0)
            ->orderByDesc('created_at_lead');

        return \Yajra\DataTables\Facades\DataTables::of($leads)
            ->addColumn('action', function ($row) {
                return '<button type="button" class="btn btn-sm btn-primary rounded-pill px-3" onclick="loadLeadVerification(' . $row->id . ')">Verify <i class="bi bi-arrow-right ms-1"></i></button>';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at_lead ? \Carbon\Carbon::parse($row->created_at_lead)->format('Y-m-d H:i') : '-';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * API to get lead details for the dropdown.
     */
    public function getLeadDetails(CustomerLead $lead)
    {
        return response()->json([
            'success' => true,
            'id' => $lead->id,
            'full_name' => $lead->full_name,
            'address' => $lead->address,
            'phone_number' => $lead->phone_number,
            'latitude' => $lead->latitude,
            'longitude' => $lead->longitude,
        ]);
    }

    /**
     * JSON data for verified leads table using Yajra DataTables.
     */
    public function verifiedData(Request $request)
    {
        $leads = CustomerLead::with(['route', 'creator'])->orderByDesc('created_at_lead');

        return \Yajra\DataTables\Facades\DataTables::of($leads)
            ->addColumn('route_name', function ($row) {
                return $row->route ? $row->route->name : '-';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator ? $row->creator->Full_Name : '-';
            })
            ->addColumn('source', function ($row) {
                return $row->source ? ucfirst($row->source) : '-';
            })
            ->addColumn('district', function ($row) {
                return $row->district ?? '-';
            })
            ->addColumn('city', function ($row) {
                return $row->city ?? '-';
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="d-flex gap-3 align-items-center">';

                // Edit Button
                $btn .= '<a href="' . route('leads.edit', $row->id) . '" class="text-secondary" data-bs-toggle="tooltip" title="Edit Lead"><i class="bi bi-pencil-square fs-5"></i></a>';

                // View Details Button (Triggers Modal)
                $btn .= '<a href="javascript:void(0)" onclick="viewLeadModal(' . $row->id . ')" class="text-primary" data-bs-toggle="tooltip" title="View Details"><i class="bi bi-eye fs-5"></i></a>';

                // Reject Button (if not visited)
                if (!$row->is_visited && $row->status != 'rejected') {
                    $btn .= '<a href="javascript:void(0)" onclick="rejectLead(' . $row->id . ')" class="text-danger" data-bs-toggle="tooltip" title="Reject Lead"><i class="bi bi-x-circle fs-5"></i></a>';
                }

                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('status', function ($row) {
                $status = $row->status;
                $badgeClass = 'bg-soft-secondary text-secondary';
                if ($status == 'pending')
                    $badgeClass = 'bg-soft-warning text-warning';
                elseif ($status == 'pending-approved')
                    $badgeClass = 'bg-soft-info text-info';
                elseif ($status == 'agreement-signed')
                    $badgeClass = 'bg-soft-primary text-primary';
                elseif ($status == 'loan-issued')
                    $badgeClass = 'bg-soft-success text-success';
                elseif ($status == 'rejected')
                    $badgeClass = 'bg-soft-danger text-danger';

                return '<span class="badge ' . $badgeClass . '">' . ucfirst($status) . '</span>';
            })
            ->editColumn('is_visited', function ($row) {
                if ($row->is_visited) {
                    return '<span class="badge bg-soft-success text-success">Visited</span>';
                }
                return '<span class="badge bg-soft-secondary text-secondary">Not Visited</span>';
            })
            ->rawColumns(['action', 'status', 'is_visited'])
            ->make(true);
    }

    /**
     * Display the specified resource for verified leads (Modal Content).
     */
    public function getVerifiedLeadDetailsModal($id)
    {
        $lead = CustomerLead::with('images', 'businessCategory')->findOrFail($id);

        return view('pages.leads.partials.verified_lead_modal_content', compact('lead'));
    }

    /**
     * Display the specified resource for verified leads (Full Page).
     */
    public function showVerifiedDetails($id)
    {
        $lead = CustomerLead::with('images')->findOrFail($id);
        $images = $lead->images;

        return view('pages.leads.show', compact('lead', 'images'));
    }

    /**
     * Display the specified resource.
     */
    // public function show($id)
    // {
    //     $lead = CustomerLead::findOrFail($id);
    //     $images = \App\Models\LeadHasImages::where('lead_id', $id)->get();

    //     return view('pages.leads.show', compact('lead', 'images'));
    // }

    /**
     * Show the customer road map.
     */
    public function customer_road_map(string $id)
    {
        $customer = CustomerLead::find($id);
        if ($customer) {
            $customer_name = $customer->full_name;
            $customer_log = \App\Models\LeadActivity::with('user')
                ->where('lead_id', $id)
                ->orderBy('created_at', 'desc')
                ->get();
            return view('pages.leads.CustomerRoadMap', compact('id', 'customer_name', 'customer_log'));
        }
        return redirect()->back();
    }

    /**
     * Get routes for a given city ID.
     */
    public function getRouteForCity(Request $request)
    {
        $cityId = $request->input('city_id');

        $routes = \App\Models\RouteHasCityForCityApi::where('id', $cityId)
            ->orWhere('API_id', $cityId)
            ->get();

        return response()->json([
            'success' => true,
            'item' => $routes
        ], 200);
    }

    /**
     * Reject the specified lead.
     */
    public function reject($id)
    {
        $lead = CustomerLead::find($id);
        if ($lead) {
            $lead->status = 'rejected';
            $lead->save();
            $lead->logActivity('rejected', 'Lead rejected');
            return response()->json(['success' => true, 'message' => 'Lead rejected successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Lead not found.'], 404);
    }


    /**
     * Mark a lead as verified/visited.
     */
    public function markAsVisited(Request $request, CustomerLead $lead)
    {
        try {
            //code...
            $request->validate([
                'visited_latitude' => 'required|numeric',
                'visited_longitude' => 'required|numeric',
                'visit_notes' => 'required|string|max:5000',
                'verification_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Max 5MB
            ]);

            $lead->is_visited = 1;
            $lead->visited_latitude = $request->visited_latitude;
            $lead->visited_longitude = $request->visited_longitude;
            $lead->visit_notes = $request->visit_notes;
            $lead->updated_by = session('userid', 1);

            // Handle Image Upload
            if ($request->hasFile('verification_image')) {
                $file = $request->file('verification_image');
                $path = \Illuminate\Support\Facades\Storage::disk('public')->put('verification_images', $file);
                $lead->verification_image = $path;
            }

            $lead->save();

            $logProperties = [
                'visited_latitude' => $request->visited_latitude,
                'visited_longitude' => $request->visited_longitude,
                'visit_notes' => $request->visit_notes
            ];

            if (isset($lead->verification_image)) {
                $logProperties['verification_image'] = $lead->verification_image;
            }

            $lead->logActivity('visited', 'Lead marked as visited', $logProperties);

            return response()->json([
                'success' => true,
                'message' => 'Lead marked as visited successfully.',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Show global map with all leads.
     */
    public function globalMap()
    {
        // Get all leads that have a location captured
        $leads = CustomerLead::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('id', 'full_name', 'address', 'latitude', 'longitude', 'status', 'is_visited')
            ->get();

        return view('pages.leads.global_map', compact('leads'));
    }

    /**
     * Handle Agreement Image Upload.
     */
    public function uploadAgreementImages(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:customer_leads,id',
        ]);

        // Fetch Agreement Image Types to build dynamic validation rules
        $imageTypesSetting = AppSettings::where('key', 'agreement_image_types')->value('value');
        $validationRules = [];
        $customAttributes = [];
        $imageTypes = [];

        if ($imageTypesSetting) {
            $imageTypes = json_decode($imageTypesSetting, true);
            if (is_array($imageTypes)) {
                foreach ($imageTypes as $imageType) {
                    $fieldName = 'image_' . str_replace(' ', '_', strtolower($imageType['name']));
                    $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);

                    if (isset($imageType['is_required']) && $imageType['is_required']) {
                        $validationRules[$fieldName] = 'required|image|mimes:jpeg,png,jpg,gif';
                    } else {
                        $validationRules[$fieldName] = 'nullable|image|mimes:jpeg,png,jpg,gif';
                    }
                    $customAttributes[$fieldName] = $imageType['name'];
                }
            }
        }

        // Apply dynamic validation
        $request->validate($validationRules, [], $customAttributes);

        DB::beginTransaction();
        try {
            $leadId = $request->input('lead_id');
            $directory = 'agreement_images'; // Separate directory for agreements

            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            foreach ($imageTypes as $imageType) {
                $fieldName = 'image_' . str_replace(' ', '_', strtolower($imageType['name']));
                $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);

                if ($request->hasFile($fieldName)) {
                    $file = $request->file($fieldName);
                    $path = Storage::disk('public')->putFile($directory, $file);

                    // Get image location if provided
                    $imageLat = $request->input($fieldName . '_latitude');
                    $imageLng = $request->input($fieldName . '_longitude');

                    // Save image record
                    LeadHasImages::create([
                        'lead_id' => $leadId,
                        'image_path' => $path,
                        'image_type' => $imageType['name'],
                        'latitude' => $imageLat,
                        'longitude' => $imageLng,
                    ]);
                }
            }

            // Update Lead Status to 'agreement-signed'
            $lead = CustomerLead::find($leadId);
            if ($lead) {
                $lead->status = 'agreement-signed';
                $lead->save();
                $lead->logActivity('agreement_signed', 'Agreement images uploaded and lead status updated');
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Agreement images uploaded and lead status updated successfully.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', Arr::flatten($e->errors()))
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload images: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display a listing of lead activities.
     */
    public function activityLogs()
    {
        $users = \App\Models\User::orderBy('Full_Name')->get();
        $actions = \App\Models\LeadActivity::distinct()->pluck('action');
        return view('pages.leads.activity_logs', compact('users', 'actions'));
    }

    public function activityLogsData(Request $request)
    {
        $query = \App\Models\LeadActivity::with(['lead', 'user'])->select('lead_activities.*');

        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->has('user_id') && !empty($request->user_id) && $request->user_id != 'all') {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('action') && !empty($request->action) && $request->action != 'all') {
            $query->where('action', $request->action);
        }

        return DataTables::of($query)
            ->editColumn('created_at', function ($activity) {
                return $activity->created_at->format('Y-m-d H:i:s');
            })
            ->editColumn('user_id', function ($activity) {
                return $activity->user ? $activity->user->Full_Name : 'System';
            })
            ->editColumn('lead_id', function ($activity) {
                return $activity->lead ? $activity->lead->full_name : 'Unknown Lead';
            })
            ->editColumn('action', function ($activity) {
                return ucfirst(str_replace('_', ' ', $activity->action));
            })
            ->addColumn('action_btn', function ($activity) {
                return '<button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="viewActivityDetails(' . $activity->id . ')"><i class="bi bi-eye-fill me-1"></i> Detailed</button>';
            })
            ->rawColumns(['action_btn'])
            ->make(true);
    }

    public function getActivityDetails($id)
    {
        $activity = \App\Models\LeadActivity::with(['lead', 'user'])->findOrFail($id);
        return response()->json($activity);
    }

    private function resolveNics($nic)
    {
        $nic = strtoupper(trim($nic));
        $data = ['new_nic' => null, 'old_nic' => null];

        if (empty($nic)) {
            return $data;
        }

        if (strlen($nic) === 10) {
            // Check if Old Format (9 digits + letter)
            // Strict regex check could be added: ^[0-9]{9}[VvXx]$
            $data['old_nic'] = $nic;

            // Convert to New (19 + 5 digits + 0 + 4 digits)
            // Example: 853400937V -> 198534000937
            $base = substr($nic, 0, 9);
            $data['new_nic'] = '19' . substr($base, 0, 5) . '0' . substr($base, 5, 4);
        } elseif (strlen($nic) === 12) {
            // New format
            $data['new_nic'] = $nic;

            // Convert to Old if starts with 19 (Born in 1900s)
            if (str_starts_with($nic, '19')) {
                // 198534000937 -> 853400937V
                // Skip '19' (0-1), take next 5 (2-6), skip '0' (7), take next 4 (8-11)
                $oldBase = substr($nic, 2, 5) . substr($nic, 8, 4);
                $data['old_nic'] = $oldBase . 'V';
            }
        } else {
            // Fallback: Just assign to new_nic (or handled by validation)
            $data['new_nic'] = $nic;
        }

        return $data;
    }

    public function getRouteCount(Request $request)
    {
        $routeId = $request->input('route_id');
        if (!$routeId) {
            return response()->json(['count' => '001']);
        }

        $count = Customer::where('route_id', $routeId)->count();
        $next = $count + 1;

        return response()->json(['count' => str_pad($next, 3, '0', STR_PAD_LEFT)]);
    }

    /**
     * Get all routes for the Assign Route modal.
     */
    public function getRoutesForAssign(Request $request)
    {
        try {
            $leadId = $request->input('id');

            // 🎯 Get the current assigned route_id directly from the database
            $currentRouteId = CustomerLead::where('id', $leadId)->value('route_id');

            // 🔍 Fetching all routes
            $routes = Route::select('id_route', 'name')
                ->orderBy('id_route')
                ->get();

            // 📦 Return as separate keys
            return response()->json([
                'current_route_id' => $currentRouteId,
                'routes' => $routes
            ]);
        } catch (\Exception $e) {
            \Log::error('getRoutesForAssign error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to retrieve routes.'], 500);
        }
    }

    /**
     * Get all active collectors (users) for the Assign Route modal.
     */
    public function getAllCollectors(Request $request)
    {
        try {
            $leadId = $request->input('id');

            // 🎯 Get the currently assigned collector for this lead from the operations table
            $currentCollectorId = \App\Models\CollectorHasLeadForOperations::where('lead_id', $leadId)
                ->value('collector_id');

            // 🔍 Fetching all active collectors
            $collectors = User::select('id', 'Full_Name')
                ->where('Status', '1')
                ->orderBy('Full_Name')
                ->get();

            // 📦 Return both the list and the current selection
            return response()->json([
                'collectors' => $collectors,
                'current_collector_id' => $currentCollectorId
            ]);
        } catch (\Exception $e) {
            \Log::error('getAllCollectors error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load collectors'], 500);
        }
    }

    /**
     * Save the assignment of a collector to a lead.
     */
    // public function assignCollectorToLead(Request $request)
    // {
    //     // 🔒 Start transaction to ensure both updates succeed together
    //     DB::beginTransaction();
    //     try {
    //         $request->validate([
    //             'lead_id'      => 'required|integer',
    //             'route_id'     => 'required|integer',
    //             'collector_id' => 'required|integer',
    //         ]);

    //         $userId = auth()->id();

    //         CollectorHasLeadForOperations::updateOrCreate(
    //             ['lead_id' => $request->lead_id],
    //             [
    //                 'route_id'     => $request->route_id,
    //                 'collector_id' => $request->collector_id,
    //                 'created_by'   => $userId,
    //                 'updated_by'   => $userId,
    //             ]
    //         );

    //         // 2️⃣ 🔄 Update the route_id in the CustomerLead table
    //         CustomerLead::where('id', $request->lead_id)->update([
    //             'route_id' => $request->route_id
    //         ]);

    //         DB::commit(); // ✅ Save changes

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Collector assigned successfully!',
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack(); // ❌ Revert changes if error occurs
    //         \Log::error('assignCollectorToLead error: ' . $e->getMessage());
    //         return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    //     }
    // }

    public function assignCollectorToLead(Request $request)
    {
        // dd($request);
        \DB::beginTransaction();
        try {
            $request->validate([
                'lead_id'      => 'required|integer',
                'route_id'     => 'required|integer',
                'collector_id' => 'required|integer',
            ]);

            $userId = auth()->id();
            $userName = auth()->user()->Full_Name;
            $lead = CustomerLead::findOrFail($request->lead_id);

            // 🔍 Fetch route names using the correct primary key 'id_route'
            $oldRoute = \App\Models\Route::where('id_route', $lead->route_id)->first();
            $newRoute = \App\Models\Route::where('id_route', $request->route_id)->first();

            // 🔍 Fetch collector info
            $oldAssignment = CollectorHasLeadForOperations::where('lead_id', $lead->id)->latest()->first();
            $oldCollector = $oldAssignment ? \App\Models\User::find($oldAssignment->collector_id) : null;
            $newCollector = \App\Models\User::find($request->collector_id);

            $autoComments = [];
            $now = now()->format('Y-m-d H:i:s');

            // 🛣️ Route Change Logic
            if ($lead->route_id != $request->route_id) {
                $oldRouteName = $oldRoute->name ?? 'None';
                $newRouteName = $newRoute->name ?? 'Unknown';
                $autoComments[] = "Route was changed from {$oldRouteName} to {$newRouteName} by {$userName} on {$now}";
            }

            // 👤 Collector Change Logic
            if (!$oldAssignment || $oldAssignment->collector_id != $request->collector_id) {
                $oldCollName = $oldCollector->Full_Name ?? 'None';
                $newCollName = $newCollector->Full_Name ?? 'Unknown';
                $autoComments[] = "Collector was changed from {$oldCollName} to {$newCollName} by {$userName} on {$now}";
            }

            // dd($autoComments);

            // 1️⃣ Update or Create Assignment
            CollectorHasLeadForOperations::updateOrCreate(
                ['lead_id' => $request->lead_id],
                [
                    'route_id'     => $request->route_id,
                    'collector_id' => $request->collector_id,
                    'created_by'   => $userId,
                    'updated_by'   => $userId,
                ]
            );

            // 2️⃣ Update Lead Table
            $lead->update(['route_id' => $request->route_id]);

            // 3️⃣ Manually create comments in the table 📝
            foreach ($autoComments as $commentText) {
                \App\Models\CustomerLeadHasComment::create([
                    'customer_lead_id' => $lead->id,
                    'uploaded_user'    => $userId,
                    'text'             => $commentText,
                    'stage'            => 'assignment_change',
                ]);
            }

            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Assignment and comments updated successfully!']);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('assignCollectorToLead error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

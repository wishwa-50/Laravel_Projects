<?php

namespace App\Http\Controllers\API;

use App\Repositories\CustomerRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomersController
{
    protected $customerRepository;

    public function __construct(CustomerRepository $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    /**
     * GET /api/customers
     * Query params:
     *  - per_page (default 10)
     *  - search   (matches First_Name, Last_Name, NIC, cus_number, Contact_No)
     *  - route_id, status
     */
    public function index(Request $request)
    {
        $branchId = (int) $request->attributes->get('branch_id');
        $search   = trim((string) $request->query('search', ''));
        $routeId  = $request->query('route_id');
        $status   = $request->query('status'); // optional, but we'll default to 1
        $perPage = (int) $request->query('per_page', 100);

        // Subquery: aggregated groups per customer
        $groupsSub = DB::table('group_has_customer as ghc')
            ->leftJoin('customer_group as cg', 'cg.idCustomer_Group', '=', 'ghc.group_id')
            ->select('ghc.cus_id', DB::raw('GROUP_CONCAT(DISTINCT cg.Name ORDER BY cg.Name SEPARATOR ", ") as group_names'))
            ->groupBy('ghc.cus_id');

        $q = DB::table('customer as c')
            ->leftJoin('route as r', 'r.id', '=', 'c.route_id')
            ->leftJoinSub($groupsSub, 'gsub', function ($j) {
                $j->on('gsub.cus_id', '=', 'c.idCustomer');
            })
            ->where('c.branch_id', $branchId)
            ->where('c.Status', 1) // ✅ Only active customers
            ->select([
                'c.idCustomer',
                'c.Customer_Group_idCustomer_Group',
                'c.cus_number',
                'c.Title',
                'c.First_Name',
                'c.Last_Name',
                'c.Email',
                'c.Contact_No',
                'c.contact_number_2',
                'c.Nic',
                'c.Gender',
                'c.Dob',
                'c.Customer_Risk_Level',
                'c.Address',
                'c.Address_02',
                'c.Address_03',
                'c.Per_Address_01',
                'c.Per_Address_02',
                'c.Per_Address_03',
                'c.City',
                'c.State',
                'c.Landline',
                'c.Note',
                'c.Longitude',
                'c.Latitude',
                'c.Gua_title',
                'c.Gua_name',
                'c.Guardian_gender',
                'c.Gua_relation',
                'c.Gua_occu',
                'c.Gua_contact',
                'c.Gua_address',
                'c.Gua_nic',
                'c.Cus_phto',
                'c.Status',
                'c.civil_status',
                'c.occu_job_position',
                'c.occu_monthly_salary',
                'c.occu_address_01',
                'c.occu_address_02',
                'c.occu_address_03',
                'c.occu_contact_no',
                'c.occu_longitude',
                'c.occu_latitude',
                'c.points',
                'c.route_id',
                'c.Comment',
                'c.business_registration',
                'c.branch_id',
                'r.name as route_name',
                DB::raw('IFNULL(gsub.group_names, "") as group_names'),
            ])
            ->orderBy('c.idCustomer', 'desc');

        if ($routeId) {
            $q->where('c.route_id', $routeId);
        }

        if ($status !== null && $status !== '') {
            $q->where('c.Status', $status);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $q->where(function ($w) use ($like) {
                $w->where('c.First_Name', 'LIKE', $like)
                    ->orWhere('c.Last_Name', 'LIKE', $like)
                    ->orWhere('c.Nic', 'LIKE', $like)
                    ->orWhere('c.cus_number', 'LIKE', $like)
                    ->orWhere('c.Contact_No', 'LIKE', $like);
            });
        }

        // ✅ Get all records (no pagination)
        $items = $q->get();

        return response()->json([
            'status' => 'success',
            'customers' => $items,
        ], 200);
    }


    /**
     * GET /api/customers/{id}
     * Full details for one customer (branch-scoped), with route & groups.
     */
    public function show(Request $request, int $id)
    {
        $branchId = (int) $request->attributes->get('branch_id');

        $groupsSub = DB::table('group_has_customer as ghc')
            ->leftJoin('customer_group as cg', 'cg.idCustomer_Group', '=', 'ghc.group_id')
            ->select('ghc.cus_id', DB::raw('GROUP_CONCAT(DISTINCT cg.Name ORDER BY cg.Name SEPARATOR ", ") as group_names'))
            ->groupBy('ghc.cus_id');

        $row = DB::table('customer as c')
            ->leftJoin('route as r', 'r.id', '=', 'c.route_id')
            ->leftJoinSub($groupsSub, 'gsub', function ($j) {
                $j->on('gsub.cus_id', '=', 'c.idCustomer');
            })
            ->where('c.branch_id', $branchId)
            ->where('c.idCustomer', $id)
            ->select([
                'c.*',
                'r.name as route_name',
                DB::raw('IFNULL(gsub.group_names, "") as group_names'),
            ])
            ->first();

        if (!$row) {
            return response()->json(['status' => 'error', 'message' => 'Customer not found'], 404);
        }

        return response()->json([
            'status'   => 'success',
            'customer' => $row,
        ], 200);
    }

    /**
     * GET /api/customer/{id}/full-data
     * Full details for one customer including loans, savings accounts, and nested relationships
     */
    public function fullData(Request $request, int $id)
    {
        $branchId = (int) $request->attributes->get('branch_id');

        $result = $this->customerRepository->getFullDataByCustomerId($id, $branchId);

        if (!$result) {
            return response()->json(['status' => 'error', 'message' => 'Customer not found'], 404);
        }

        $customer = $result['customer'];
        $loans    = $result['loans'];

        if ($branchId && $customer->branch_id !== $branchId && $customer->branch_id !== null) {
            return response()->json(['status' => 'error', 'message' => 'Customer not found in this branch'], 404);
        }

        return response()->json([
            'status'   => 'success',
            'loans'    => $loans
        ], 200);
    }

    /**
     * GET /api/customer/{id}/active-profile
     * Summarized profile for a customer based on the image provided.
     */
    public function activeProfile(Request $request, int $id)
    {
        $branchId = (int) $request->attributes->get('branch_id');

        $customer = \App\Models\Customer::with([
            'route',
            'group_has_customers.group.center',
            'loans'
        ])->find($id);

        if (!$customer) {
            return response()->json(['status' => 'error', 'message' => 'Customer not found'], 404);
        }

        if ($branchId && $customer->branch_id !== $branchId && $customer->branch_id !== null) {
            return response()->json(['status' => 'error', 'message' => 'Customer not found in this branch'], 404);
        }

        $firstGroupRelation = $customer->group_has_customers->first();
        $group = $firstGroupRelation?->group;
        $center = $group?->center;

        $loans = $customer->loans;

        $activeLoans = $loans->where('loan_status', 'active');
        $settledLoans = $loans->where('loan_status', 'settled');

        $activeCount = $activeLoans->count();
        $settledCount = $settledLoans->count();

        $activeRepaymentSum = $activeLoans->avg('repayment_rate') ?? 0;
        $settledRepaymentSum = $settledLoans->avg('repayment_rate') ?? 0;

        $overdueCount = $activeLoans->where('arrears_amount', '>', 0)->count();
        $writeOffCount = $loans->where('loan_status', 'write-off')->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'route' => $customer->route?->name ?? '—',
                'center' => $center?->center_name ?? '—',
                'group' => $group?->name ?? '—',
                'active_loans' => [
                    'count' => $activeCount,
                    'crr' => round($activeRepaymentSum, 2)
                ],
                'settled_loans' => [
                    'count' => $settledCount,
                    'crr' => round($settledRepaymentSum, 2)
                ],
                'overdue' => $overdueCount,
                'write_off' => $writeOffCount
            ]
        ], 200);
    }
}

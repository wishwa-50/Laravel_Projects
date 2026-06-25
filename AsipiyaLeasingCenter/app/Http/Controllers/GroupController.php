<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Http\Requests\GroupRequest;
use App\Models\Customer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GroupController extends Controller
{


    protected $customerLogController;

    public function __construct(CustomerLogController $customerLogController)
    {
        $this->customerLogController = $customerLogController;
    }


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
    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupRequest $request)
    {
        $validated = $request->validated();

        // Fallback: If name is not provided (removed from form), use group_code
        // if (!isset($validated['name'])) {
        //     $validated['name'] = $validated['group_code'];
        // }

        // Check uniqueness if necessary, though validation rules usually handle it. 
        // Logic from original controller: check group_code and center_id.
        // We can use 'unique' rule in Request, but for now reproducing check if needed or relying on create failure if unique constraint exists.
        // However, user wanted simpler logic like RouteController.

        $check = Group::where('group_code', $validated['group_code'])
            ->where('center_id', $validated['center_id'])
            ->exists();

        if ($check) {
            return response()->json([
                'success' => false,
                'message' => 'The given data was invalid.',
                'errors' => [
                    'group_code' => ['Group already exists in this center.']
                ]
            ], 422);
        }

        $group = Group::create($validated);

        if ($group) {
            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'create',
                'entity_type' => 'group',
                'entity_id' => $group->id,
                'entity_name' => $group->group_code,
                'details' => $validated,
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($group)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'create',
                    'entity_name' => $group->group_code, // Use code or name
                    'details' => $validated,
                    'ip_address' => request()->ip()
                ])
                ->log('Group Created'); // Group Created

            return response()->json(['success' => true, 'message' => 'Group created successfully!', 'id' => $group->id], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to create group'], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customers = Customer::whereHas('group_has_customers', function ($q) use ($id) {
            $q->where('group_id', $id);
        })
            ->with('savingAccounts')
            ->where('branch_id', session('branch_id'))
            ->get()
            ->map(function ($customer) {
                    // Count active loans
                    $activeLoansCount = $customer->loans()
                        ->whereIn('loan_status', ['active', 'disbursed', 'approved'])
                        ->count();

                    // Get photo URL from external data if available
                    $photo = null;
                    $externalData = $customer?->external_data ?? null;
                    if ($externalData) {
                        $photo = $externalData['customer'][0]['Customer_Photo'] ?? ($externalData['Customer_Photo'] ?? ($externalData['Photo'] ?? ($externalData['photo'] ?? null)));
                    }

                    return [
                        'id'                => $customer->id,
                        'name'              => $customer->name_with_initials,
                        'last_name'         => $customer->last_name,
                        'nic'               => $customer->new_nic ?? $customer->old_nic,
                        'contact_no'        => $customer->contact_no,
                        'acc_center_cus_id' => $customer->acc_center_cus_id,
                        'active_loans_count'=> $activeLoansCount,
                        'photo'             => $photo,
                        'customer_code'     => $customer->customer_code,
                        'savings'           => $customer->savingAccounts->sum('balance'),
                        'address'           => $externalData ? $externalData['customer'][0]['Per_Address_Line_1'] . ', ' . $externalData['customer'][0]['Per_Address_Line_2'] . ', ' . $externalData['customer'][0]['Per_Address_Line_3'] : null,
                    ];
                });

        return response()->json(['item' => $customers], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $group = Group::find($id);
        if ($group) {
            return response()->json(['item' => $group], 200);
        }
        return response()->json(['item' => null], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GroupRequest $request)
    {
        try {
            $validated = $request->validated();

            // Fallback: If name is not provided (removed from form), use group_code
            // if (!isset($validated['name'])) {
            //     $validated['name'] = $validated['group_code'];
            // }

            $group = Group::find($request->group_id);

            if (!$group) {
                return response()->json(['success' => false, 'message' => 'Group not found.'], 404);
            }

            $group->update($validated);

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'update',
                'entity_type' => 'group',
                'entity_id' => $group->id,
                'entity_name' => $group->group_code,
                'details' => $validated,
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($group)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'update',
                    'entity_name' => $group->group_code,
                    'details' => $validated,
                    'ip_address' => request()->ip()
                ])
                ->log('Group Updated'); // Group Updated

            return response()->json(['success' => true, 'message' => 'Group updated successfully!'], 200);
        } catch (Exception $e) {
            Log::error('Group Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update group'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {}


    public function load_group_details(string $id)
    {
        $group = Group::where('center_id', '=', $id)
            ->withCount(['groupCustomers as members'])
            // ->where('branch_id', session('branch_id'))
            ->get();

        return response()->json(['message' => 'Customers updated successfully', 'item' => $group], 200);
    }

    public function removeMember(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'customer_id' => 'required|exists:customers,id',
        ]);

        try {
            $group = Group::findOrFail($request->group_id);

            if (!$group->customers()->where('customer_id', $request->customer_id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Member was not in this group.'], 404);
            }

            $group->customers()->detach($request->customer_id);

            // Custom Activity Log
            \App\Models\FieldStructureActivity::create([
                'user_id' => user_data('idUser'),
                'user_name' => user_data('full_name'),
                'branch_id' => session('branch_id'),
                'action' => 'remove_member',
                'entity_type' => 'group',
                'entity_id' => $group->id,
                'entity_name' => $group->group_code,
                'details' => ['customer_id' => $request->customer_id],
                'ip_address' => request()->ip()
            ]);

            // Spatie Activity Log
            activity()
                ->performedOn($group)
                ->withProperties([
                    'user_id' => user_data('idUser'),
                    'user_name' => user_data('full_name'),
                    'branch_id' => session('branch_id'),
                    'action' => 'remove_member',
                    'entity_name' => $group->group_code,
                    'details' => ['customer_id' => $request->customer_id],
                    'ip_address' => request()->ip()
                ])
                ->log('Member Removed'); // Member Removed

            return response()->json(['success' => true, 'message' => 'Member removed successfully!']);
        } catch (\Exception $e) {
            Log::error('Remove Member Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to remove member.'], 500);
        }
    }
}

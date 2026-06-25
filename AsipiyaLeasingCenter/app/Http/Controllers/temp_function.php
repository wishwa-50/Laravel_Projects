    public function load_customer($type, $id)
    {
        $branchId = session('branch_id');
        $customers = [];

        if ($type == 3) {
            // Cross Customer (Group members)
            $customer = \App\Models\Customer::with('group_has_customers')->find($id);
            if ($customer && $customer->group_has_customers->isNotEmpty()) {
                $groupIds = $customer->group_has_customers->pluck('groups_id')->unique();
                $groupCustomers = \App\Models\GroupHasCustomer::with('customer')
                    ->whereIn('groups_id', $groupIds)
                    ->where('customer_id', '!=', $id)
                    ->get();
                $customers = $groupCustomers->pluck('customer')->unique('id')->values();
            }
        } else {
            // type 1 (Guardian) or 2 (Separate/All)
            $customers = \App\Models\Customer::where('branch_id', $branchId)
                ->where('id', '!=', $id)
                ->limit(100)
                ->get();
        }

        $mappedCustomers = collect($customers)->map(function($cus) {
            return [
                'idCustomer' => $cus->id,
                'First_Name' => $cus->first_name,
                'Last_Name' => $cus->last_name,
                'Nic' => $cus->new_nic ?? $cus->old_nic,
                'Contact_No' => $cus->contact_no,
                'acc_center_cus_id' => $cus->acc_center_cus_id
            ];
        });

        return response()->json(['customer' => $mappedCustomers]);
    }

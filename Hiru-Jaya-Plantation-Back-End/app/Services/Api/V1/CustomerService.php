<?php

namespace App\Services\Api\V1;

use App\Models\Customer;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Traits\SaveImageTrait;


class CustomerService
{
    use SaveImageTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Customer::query();
            $customerService = new QueryFilter();
            $users = $customerService->apply($query, $filters)->get();

            return $users;
        } catch (\Throwable $th) {
            Log::error('Customers filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Customer
    {

        try {
            // if ($sales_person_photo) {
            //     $imagePath = $sales_person_photo->store('profile_photo', 'public');
            //     $imageUrl = asset('storage/' . $imagePath);
            // } else {
            //     $imageUrl = asset('build/images/users/avatar-2.jpg');
            // }

            if (!empty($data['customer_photo'])) {
                 $imageUrl = $this->saveBase64Image($data['customer_photo'], 'profile_photo');
            } else {
                $imageUrl = asset('build/images/users/avatar-2.jpg');
            }

            // $nic_front_path = $nic_front->store('nic_front', 'public');
            // $nic_front_url = asset('storage/' . $nic_front_path);

            // $nic_back_path = $nic_back->store('nic_back', 'public');
            // $nic_back_url = asset('storage/' . $nic_back_path);

            $nic_front_url = $this->saveBase64Image($data['nic_front_photo'], 'nic_front');
            $nic_back_url = $this->saveBase64Image($data['nic_back_photo'], 'nic_back');

            $customer = new Customer();
            $customer->title = $data['title'];
            $customer->full_name = $data['full_name'];
            $customer->name_with_initials = $data['name_with_initials'];
            $customer->nic = $data['nic'];
            $customer->passport = $data['passport'];
            $customer->mobile_no = $data['mobile_no'];
            $customer->landline = $data['landline'];
            $customer->email = $data['email'];
            $customer->permanent_address = $data['permanent_address'];
            $customer->residential_address = $data['residential_address'];
            $customer->province_id = $data['province_id'];
            $customer->district_id = $data['district_id'];
            $customer->gnd = $data['gnd'];
            $customer->branch_id = $data['branch_id'];
            $customer->remark = $data['remark'];
            $customer->customer_photo = $imageUrl;
            $customer->nic_front_photo = $nic_front_url;
            $customer->nic_back_photo = $nic_back_url;
            $customer->save();

            return $customer;
        } catch (\Throwable $th) {
            Log::error('Customer creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Customer $customer, array $data): Customer
    {
        try {

            $customer->update($data);
            $customer = Customer::find($customer->id);

            return $customer;
        } catch (\Throwable $th) {
            Log::error('Customer update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Customer $customer): bool
    {
        try {
            return $customer->delete();
        } catch (\Throwable $th) {
            Log::error('Customer deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}

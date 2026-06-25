<?php

namespace App\Services\Api\V1;

use App\Models\SalesPerson;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Traits\SaveImageTrait;


class SalesPersonService
{
    use SaveImageTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = SalesPerson::query();
            $salesPersonService = new QueryFilter();
            $users = $salesPersonService->apply($query, $filters)->get();

            return $users;
        } catch (\Throwable $th) {
            Log::error('Sales Persons filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): SalesPerson
    {

        try {
            // if ($sales_person_photo) {
            //     $imagePath = $sales_person_photo->store('profile_photo', 'public');
            //     $imageUrl = asset('storage/' . $imagePath);
            // } else {
            //     $imageUrl = asset('build/images/users/avatar-2.jpg');
            // }

            if (!empty($data['sales_person_photo'])) {
                $imageUrl = $this->saveBase64Image($data['sales_person_photo'], 'profile_photo');
            } else {
                $imageUrl = asset('build/images/users/avatar-2.jpg');
            }

            // $nic_front_path = $nic_front->store('nic_front', 'public');
            // $nic_front_url = asset('storage/' . $nic_front_path);

            // $nic_back_path = $nic_back->store('nic_back', 'public');
            // $nic_back_url = asset('storage/' . $nic_back_path);

            $nic_front_url = $this->saveBase64Image($data['nic_front_photo'], 'nic_front');
            $nic_back_url = $this->saveBase64Image($data['nic_back_photo'], 'nic_back');

            $salesPerson = new SalesPerson();
            $salesPerson->title = $data['title'];
            $salesPerson->full_name = $data['full_name'];
            $salesPerson->name_with_initials = $data['name_with_initials'];
            $salesPerson->nic = $data['nic'];
            $salesPerson->passport = $data['passport'] ?? null;
            $salesPerson->mobile_no = $data['mobile_no'];
            $salesPerson->landline = $data['landline'];
            $salesPerson->email = $data['email'];
            $salesPerson->permanent_address = $data['permanent_address']?? '-';
            $salesPerson->residential_address = $data['residential_address']?? '-';
            $salesPerson->branch_id = $data['branch_id'];
            // $salesPerson->reporting_sales_person_hierarchy_id = $data['reporting_sales_person_hierarchy_id']?? null;
            $salesPerson->commision_method = $data['commision_method']?? '-';
            $salesPerson->commision_rate = $data['commision_rate']?? null;
            $salesPerson->commision_price = $data['commision_price']?? null;
            $salesPerson->Remark = $data['Remark'];
            $salesPerson->sales_person_photo = $imageUrl;
            $salesPerson->nic_front_photo = $nic_front_url;
            $salesPerson->nic_back_photo = $nic_back_url;
            $salesPerson->save();
            $salesPerson->generateSalesCode(); //generate and insert sales code

            return $salesPerson;
        } catch (\Throwable $th) {
            Log::error('SalesPerson creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(SalesPerson $salesPerson, array $data): SalesPerson
    {
        try {

            if (!empty($data['sales_person_photo'])) {
                $data['sales_person_photo'] = $this->saveBase64Image($data['sales_person_photo'], 'profile_photo');
            } else {
                $data['sales_person_photo'] = asset('build/images/users/avatar-2.jpg');
            }

            $data['nic_front_photo'] = $this->saveBase64Image($data['nic_front_photo'], 'nic_front');
            $data['nic_back_photo'] = $this->saveBase64Image($data['nic_back_photo'], 'nic_back');


            $salesPerson->update($data);
            $salesPerson = SalesPerson::find($salesPerson->id);

            return $salesPerson;
        } catch (\Throwable $th) {
            Log::error('SalesPerson update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(SalesPerson $salesPerson): bool
    {
        try {
            return $salesPerson->delete();
        } catch (\Throwable $th) {
            Log::error('SalesPerson deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}

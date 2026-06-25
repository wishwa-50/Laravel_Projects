<?php
namespace App\Traits;

use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;

trait CheckCustomerFacility {
    public function checkCustomerFacility($models, $customerId) {
        $existingModels = [];

        foreach ($models as $model) {
            if ($model::where('customer_id', $customerId)
                ->whereNotIn('facility_status', ['settled', 'write-off','rejected','canceled'])
                ->exists()) {
                $existingModels[] = $model;
            }
        }

        return $existingModels;
    }

    public function getActiveCustomerIds() {
        $activeCustomerIds = [];
        $models = [
            LeasingFacilityDetail::class,
            BusinessLoanFacilityDetails::class,
            GroupLoanFacilityDetail::class,
            PersonalLoanFacilityDetails::class
        ];
        foreach ($models as $model) {
            $customerIds = $model::whereNotIn('facility_status', ['settled', 'write-off','rejected','canceled'])
                ->pluck('customer_id')
                ->toArray();
            $activeCustomerIds = array_merge($activeCustomerIds, $customerIds);
        }

        $activeCustomerIds = array_unique($activeCustomerIds);
        return $activeCustomerIds;
    }
}

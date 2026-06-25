<?php

namespace App\Traits;

use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;

trait MicroLoanStatusChecker
{
    public function isNotVerifiedFacility($facility_code, $customer_id)
    {
       $facility_detail = GroupLoanFacilityDetail::where('facility_code',$facility_code)->where('customer_id',$customer_id)->first();
        if(!isset($facility_detail->approved_status) || in_array($facility_detail->approved_status, ['','pending', 'loan-verification']) || $facility_detail->approved_status == null){
            return true;
        }
        return false;
    }


}

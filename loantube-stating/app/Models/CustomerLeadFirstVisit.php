<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerLeadFirstVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_lead_id',
        'first_visit_handed_over_document',
        'first_visit_sheduled_date',
        'first_visit_visited_date',
        'first_visit_latitude',
        'first_visit_longitude',
        'location_mismatch_status',
        'first_visit_address',
        'first_visit_visited',
        // Document checklist
        'doc_nic_dl_passport',
        'doc_spouse_nic_dl_passport',
        'doc_marriage_birth_certs',
        'doc_utility_bill',
        'doc_gramaniladhari_cert',
        'doc_business_registration',
        'doc_rent_agreement',
        'doc_bank_book',
        'doc_bank_statements',
        'doc_income_tax_id',
        'doc_salary_slips',
        'doc_employment_letter',
        'doc_photos_residence_business',
        'doc_location_residence_business',
        'doc_photos_vehicle',
        'doc_location_vehicle',
        'doc_cheque_for_100_rupee'
    ];

    public function customerLead()
    {
        return $this->belongsTo(CustomerLead::class);
    }
}

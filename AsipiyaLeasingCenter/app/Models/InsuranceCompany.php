<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InsuranceCompany extends Model
{
    /** @use HasFactory<\Database\Factories\InsuaranceCompaniesFactory> */
    use HasFactory;

    /** * 🛠️ Added fillable attributes for Vehicle Yard details 
     */
    protected $table = 'insuarance_companies';

    protected $fillable = [
    'company_code',
    'company_name',
    'head_office_address',
    'contact_person',
    'contact_mobile',
    'contact_email',
    'contact_person2',
    'contact_person2_mobile',
    'contact_person2_email',
    'commision_rate',
    'bank_account_no',
    'bank_account_name',
    'bank_name',
    'status',     // Added: Internal Notes
    'created_by',      // Added: User Tracking
    
];
}
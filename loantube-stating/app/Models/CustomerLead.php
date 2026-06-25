<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerLead extends Model
{
    use HasFactory;

    protected $table = 'customer_leads';

    protected $fillable = [
        'full_name',
        'email',
        'phone_number',
        'longitude',
        'latitude',
        'address',
        'notes',
        'periods',
        'type',
        'status',
        'created_at_lead',
        'created_by',
        'updated_by',
        'is_visited',
        'visit_notes',
        'visited_longitude',
        'visited_latitude',
        'loan_amount',
        'business_category_id',
        'verification_image',
        'source',
        'route_id',
        'district',
        'city',
        'recovery_officer_id',
        //these are the new coloumns that are getting added
        'title',
        'first_name',
        'last_name',
        'name_with_initials',
        'contact_no_01',
        'contact_no_02',
        'gender',
        'dob',
        'new_nic',
        'old_nic',
        'customer_code',
        'collection_type',
        'civil_status',
        'per_address_line_1',
        'per_address_line_2',
        'per_address_line_3',
        'postal_address_line_1',
        'postal_address_line_2',
        'postal_address_line_3',
        'postal_city',
        'postal_province',
        'group_id',
        'customer_photo',
        'loan_period',
        'bus_address_line_1',
        'bus_address_line_2',
        'bus_address_line_3',
        'bus_province',
        'bus_city',
        'bus_latitude',
        'bus_longitude'
    ];

    public function images()
    {
        return $this->hasMany(LeadHasImages::class, 'lead_id');
    }

    public function recoveryOfficer()
    {
        return $this->belongsTo(User::class, 'recovery_officer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function businessCategory()
    {
        return $this->belongsTo(BusinessCategory::class);
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class, 'lead_id')->orderByDesc('created_at');
    }

    public function logActivity($action, $description, $properties = [])
    {
        $this->activities()->create([
            'user_id' => session('userid') ?? auth()->id(), // Fallback to auth() if session not set
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
    public function route()
    {
        // 🔗 Establishing the belongsTo relationship using your specific keys
        return $this->belongsTo(Route::class, 'route_id', 'id_route');
    }
    public function occupations()
    {
        return $this->hasMany(LeadOccupation::class, 'lead_id');
    }

    public function bankAccounts()
    {
        return $this->hasMany(LeadBankAccount::class, 'lead_id');
    }

    public function firstVisit()
    {
        return $this->hasOne(CustomerLeadFirstVisit::class, 'customer_lead_id', 'id');
    }

    public function secondVisit()
    {
        return $this->hasOne(CustomerLeadSecondVisit::class, 'customer_lead_id', 'id');
    }

    public function agreementSigning()
    {
        return $this->hasOne(CustomerLeadAgreementSigning::class, 'customer_lead_id', 'id');
    }

    public function comments()
    {
        return $this->hasMany(CustomerLeadHasComment::class, 'customer_lead_id', 'id')->orderByDesc('created_at');
    }
    public function collectorAssignment()
    {
        // Assuming the table is collector_has_lead_for_operations
        return $this->hasOne(CollectorHasLeadForOperations::class, 'lead_id', 'id');
    }
}

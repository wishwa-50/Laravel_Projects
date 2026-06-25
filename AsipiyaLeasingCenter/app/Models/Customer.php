<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Traits\LogsActivity;

class Customer extends Model
{
    use SoftDeletes, LogsActivity;

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($customer) {
            $user = session('user_data');
            $userId = $user['userData']['idUser'] ?? auth()->id();
            $customer->created_by = $userId;
            $customer->updated_by = $userId;
        });

        static::updating(function ($customer) {
            $user = session('user_data');
            $userId = $user['userData']['idUser'] ?? auth()->id();
            $customer->updated_by = $userId;
        });

        static::deleting(function ($customer) {
            $user = session('user_data');
            $userId = $user['userData']['idUser'] ?? auth()->id();
            $customer->deleted_by = $userId;
            $customer->saveQuietly(); // Save the deleted_by change without triggering other events
        });
    }

    protected $table = 'customers';

    protected $fillable = [
        'title',
        'customer_code',
        'full_name',
        'name_with_initials',
        'first_name',
        'last_name',
        'email',
        'contact_no',
        'new_nic',
        'old_nic',
        'acc_center_cus_id',
        'route_id',
        'center_id',
        'group_id',
        'branch_id',
        'status',
        'latitude',
        'longitude',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'dob',
        'gender',
        'per_address_line_1',
        'per_address_line_2',
        'per_address_line_3',
        'postal_address_line_1',
        'postal_address_line_2',
        'postal_address_line_3',
        'postal_province',
        'postal_city',
        'contact_no_01',
        'contact_no_02',
        'lan_number',
        'email',
        'external_data',
        'latitude',
        'longitude'
    ];

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id', 'id');
    }

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function recoveryAccounts()
    {
        return $this->hasMany(CustomerRecoveryAccount::class);
    }

    public function savingAccounts()
    {
        return $this->hasMany(CustomerSavingAccount::class);
    }

    public function loans()
    {
        return $this->hasMany(CustomerLoan::class, 'customer_id', 'id');
    }

    public function group_has_customers()
    {
        return $this->hasMany(GroupHasCustomer::class);
    }

    public function documents()
    {
        return $this->hasMany(LoanDocument::class, 'customer_id', 'id');
    }

    public function ledGroups()
    {
        return $this->hasMany(Group::class, 'leader_id');
    }

    public function ledCenters()
    {
        return $this->hasMany(Center::class, 'customer_id');
    }

    public function getBranchAttribute()
    {
        return Cache::remember('branch_' . $this->branch_id, 3600, function () {
            try {
                $response = Http::timeout(5)
                    ->get(rtrim(env('ACCOUNT_CENTER_BACKEND_URL', 'https://accountcenterserver.asipiya.com'), '/') . '/api/branches/' . $this->branch_id);

                if ($response->successful()) {
                    return (object) $response->json();
                }
            } catch (\Exception $e) {
                // Log error if needed:
                Log::error('Failed to fetch branch: ' . $e->getMessage());
            }
            return null;
        });
    }

    public function getExternalDataAttribute()
    {
        if (!$this->acc_center_cus_id) return null;

        return Cache::remember('cus_external_data_' . $this->acc_center_cus_id, 3600, function () {
            $service = new \App\Services\AccountCenterService();
            $response = $service->getCustomerExternalData($this->acc_center_cus_id);

            // Handle both wrapped and unwrapped responses
            if (isset($response['success']) && $response['success'] === true && isset($response['data'])) {
                return $response['data'];
            }

            // If it seems to be the data itself (e.g. has customerBankAccounts)
            if (isset($response['customerBankAccounts']) || isset($response['bankAccounts'])) {
                return $response;
            }

            return null;
        });
    }

    /**
     * Get merged occupations (local + external)
     */
    public function getMergedOccupationsAttribute()
    {
        $externalData = $this->external_data;
        $merged = collect();

        // Add External Occupations
        if ($externalData) {
            $extOccs = $externalData['customerOccupations'] ?? $externalData['occupations'] ?? [];
            foreach ($extOccs as $extOcc) {
                $id = $extOcc['id'] ?? $extOcc['idcustomer_occupations'] ?? uniqid();

                $merged->push((object) [
                    'id' => 'ext_' . $id,
                    'type' => $extOcc['type'] ?? $extOcc['Type'] ?? '',
                    'designation' => $extOcc['designation'] ?? $extOcc['Designation'] ?? '',
                    'br_no' => $extOcc['br_no'] ?? $extOcc['BR_No'] ?? '',
                    'business_address_01' => $extOcc['business_address_01'] ?? $extOcc['Business_Address_01'] ?? '',
                    'business_address_02' => $extOcc['business_address_02'] ?? $extOcc['Business_Address_02'] ?? '',
                    'business_address_03' => $extOcc['business_address_03'] ?? $extOcc['Business_Address_03'] ?? '',
                    'contact_no' => $extOcc['contact_no'] ?? $extOcc['Contact_No'] ?? '',
                    'email' => $extOcc['email'] ?? $extOcc['Email'] ?? '',
                    'longitude' => $extOcc['longitude'] ?? $extOcc['Longitude'] ?? '',
                    'latitude' => $extOcc['latitude'] ?? $extOcc['Latitude'] ?? '',
                    'employer_name' => $extOcc['employer_name'] ?? $extOcc['Employer_Name'] ?? '',
                    'monthly_salary_income' => $extOcc['monthly_salary_income'] ?? $extOcc['Monthly_Salary_Income'] ?? $extOcc['income'] ?? 0,
                    'from_date' => $extOcc['from_date'] ?? $extOcc['From_Date'] ?? null,
                    'to_date' => $extOcc['to_date'] ?? $extOcc['To_Date'] ?? null,
                    'is_external' => true
                ]);
            }
        }

        return $merged;
    }

    /**
     * Get merged documents (local + external)
     */
    public function getMergedDocumentsAttribute()
    {
        $externalData = $this->external_data;
        $merged = collect();

        // Add External Documents
        if ($externalData) {
            $extDocs = $externalData['customerDocuments'] ?? $externalData['documents'] ?? [];
            foreach ($extDocs as $extDoc) {
                $id = $extDoc['id'] ?? $extDoc['idcustomer_documents'] ?? uniqid();

                $merged->push((object) [
                    'id' => 'ext_' . $id,
                    'name' => $extDoc['name'] ?? $extDoc['Description'] ?? 'Document',
                    'url' => $extDoc['file_url'] ?? $extDoc['Path'] ?? $extDoc['file'] ?? '#',
                    'is_external' => true
                ]);
            }
        }

        return $merged;
    }

    /**
     * Get merged bank accounts (local + external)
     */
    public function getMergedBankAccountsAttribute()
    {
        $externalData = $this->external_data;
        $merged = collect();

        // Add External Bank Accounts
        if ($externalData) {
            $extBanks = $externalData['customerBankAccounts'] ?? $externalData['bankAccounts'] ?? [];
            foreach ($extBanks as $extBank) {
                $id = $extBank['id'] ?? $extBank['idcustomer_bank_accounts'] ?? uniqid();

                $merged->push((object) [
                    'id' => 'ext_' . $id,
                    'bank_name' => $extBank['bank_name'] ?? $extBank['Bank'] ?? 'N/A',
                    'branch_name' => $extBank['branch_name'] ?? $extBank['Branch'] ?? '',
                    'account_no' => $extBank['account_no'] ?? $extBank['account_number'] ?? $extBank['Account_Number'] ?? '',
                    'account_name' => $extBank['holder_name'] ?? $extBank['account_name'] ?? $extBank['Account_Name'] ?? $this->full_name,
                    'bank_code' => $extBank['bank_code'] ?? $extBank['Bank_Code'] ?? null,
                    'branch_code' => $extBank['branch_code'] ?? $extBank['Branch_Code'] ?? null,
                    'is_external' => true
                ]);
            }
        }

        return $merged;
    }

    // Accessors for External Data Fallbacks

    public function getDobAttribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['DOB'] ?? $cust0['dob'] ?? $ext['DOB'] ?? $ext['dob'] ?? null);
    }

    public function getGenderAttribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Gender'] ?? $cust0['gender'] ?? $ext['Gender'] ?? $ext['gender'] ?? null);
    }

    public function getPerAddressLine1Attribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Per_Address_Line_1'] ?? $cust0['per_address_line_1'] ?? $ext['Per_Address_Line_1'] ?? $ext['per_address_line_1'] ?? null);
    }

    public function getPerAddressLine2Attribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Per_Address_Line_2'] ?? $cust0['per_address_line_2'] ?? $ext['Per_Address_Line_2'] ?? $ext['per_address_line_2'] ?? null);
    }

    public function getPerAddressLine3Attribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Per_Address_Line_3'] ?? $cust0['per_address_line_3'] ?? $ext['Per_Address_Line_3'] ?? $ext['per_address_line_3'] ?? null);
    }

    public function getPostalAddressLine1Attribute($value)
    {
        return $value ?: ($this->external_data['Postal_Address_Line_1'] ?? $this->external_data['postal_address_line_1'] ?? null);
    }

    public function getPostalAddressLine2Attribute($value)
    {
        return $value ?: ($this->external_data['Postal_Address_Line_2'] ?? $this->external_data['postal_address_line_2'] ?? null);
    }

    public function getPostalAddressLine3Attribute($value)
    {
        return $value ?: ($this->external_data['Postal_Address_Line_3'] ?? $this->external_data['postal_address_line_3'] ?? null);
    }

    public function getPostalProvinceAttribute($value)
    {
        return $value ?: ($this->external_data['Postal_Province'] ?? $this->external_data['postal_province'] ?? null);
    }

    public function getPostalCityAttribute($value)
    {
        return $value ?: ($this->external_data['Postal_City'] ?? $this->external_data['City'] ?? $this->external_data['postal_city'] ?? null);
    }
    
    public function getContactNo01Attribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Contact_No'] ?? $cust0['contact_no'] ?? $ext['Contact_No'] ?? $ext['contact_no'] ?? null);
    }

    public function getLatitudeAttribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Latitude'] ?? $cust0['latitude'] ?? $ext['Latitude'] ?? $ext['latitude'] ?? null);
    }

    public function getLongitudeAttribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Longitude'] ?? $cust0['longitude'] ?? $ext['Longitude'] ?? $ext['longitude'] ?? null);
    }

    public function getContactNo02Attribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Contact_No_02'] ?? $cust0['contact_no_02'] ?? $ext['Contact_No_02'] ?? $ext['contact_no_02'] ?? null);
    }

    public function getLanNumberAttribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Lan_Number'] ?? $cust0['lan_number'] ?? $ext['Lan_Number'] ?? $ext['lan_number'] ?? null);
    }

    public function getEmailAttribute($value)
    {
        $ext = $this->external_data;
        $cust0 = $ext['customer'][0] ?? null;
        return $value ?: ($cust0['Email'] ?? $cust0['email'] ?? $ext['Email'] ?? $ext['email'] ?? null);
    }

    public function getActivitylogOptions(): \Spatie\Activitylog\LogOptions
    {
        return \Spatie\Activitylog\LogOptions::defaults()
            ->logAll()
            ->dontSubmitEmptyLogs();
    }

    public function tapActivity(\Spatie\Activitylog\Contracts\Activity $activity, string $eventName)
    {
        $user = session('user_data');
        if ($user && isset($user['userData']['idUser'])) {
            $activity->causer_type = 'App\Models\User';
            $activity->causer_id = $user['userData']['idUser'];
        }
    }
}

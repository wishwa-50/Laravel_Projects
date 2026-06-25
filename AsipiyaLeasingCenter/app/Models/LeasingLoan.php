<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeasingLoan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'leasing_loan';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'leasing_vehicle_id';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'leasing_vehicle_id',
        'customer_leasing_id',
        'loan_no',
        'loan_type',
        'created_date_time',
        'approval_end_date_time',
        'disbursed_date_time',
        'created_by',
        'updated_by',
        'disbursed_user',
        'customer_id',
        'route_id',
        'center_id',
        'groups_id',
        'product_id',
        'product_code',
        'interest_method',
        'loan_period_type',
        'loan_period',
        'interest_period_type',
        'interest_period',
        'interest_rate',
        'collection_period_type',
        'collection_duration',
        'collection_date_type',
        'first_collection_date',
        'collection_day',
        'product_item_id',
        'panelty_active_status',
        'panelty_method',
        'panelty_rate',
        'panelty_apply_type',
        'panelty_start_after_days',
        'total_additional_charge',
        'recovery_account_status',
        'saving_acount_status',
        'saving_amount_type',
        'saving_collection_type',
        'saving_amount',
        'saving_account_monthly_interest',
        'saving_amount_on_every_installments',
        'loan_amount',
        'interest_amount',
        'total_loan_amount',
        'other_charges_total',
        'other_charges_on_disburse',
        'other_charges_on_first_installment',
        'other_charges_on_every_installments',
        'other_charges_additional_added',
        'disburse_amount',
        'installment_amount',
        'total_panalty_amount',
        'total_paid_amount',
        'capital_balance',
        'interest_balance',
        'total_loan_balance',
        'panalty_balance',
        'other_charges_balance',
        'additional_charges_balance',
        'collectable_savings_balance',
        'total_balance',
        'loan_status',
        'lending_officer_id',
        'recovery_officer_id',
        'branch_id',
        'bank_account_id',
        'deleted_by',
        'deleted_reson',
        'arrears_amount',
        'today_due_amount',
        'last_calculated_at',
        'maturity_date',
        'inspection_date',
    ];

    /**
     * Relationships
     */
    public function leasingVehicle()
    {
        return $this->belongsTo(LeasingVehicle::class, 'leasing_vehicle_id', 'id');
    }

    public function customerLeasing()
    {
        return $this->belongsTo(CustomerLeasing::class, 'customer_leasing_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'groups_id');
    }

    /**
     * Officer Name Accessors
     */
    public function getLendingOfficerNameAttribute()
    {
        return $this->getUserNameFromService($this->lending_officer_id);
    }

    public function getRecoveryOfficerNameAttribute()
    {
        return $this->getUserNameFromService($this->recovery_officer_id);
    }

    private function getUserNameFromService($userId)
    {
        if (!$userId) return 'N/A';

        return \Illuminate\Support\Facades\Cache::remember('ac_user_name_' . $userId, 3600, function () use ($userId) {
            try {
                $service = app(\App\Services\AccountCenterService::class);
                $data = $service->getUserData($userId);

                if ($data) {
                    if (isset($data['user']) && is_array($data['user']) && !empty($data['user'])) {
                        $user = is_array($data['user'][0]) ? $data['user'][0] : $data['user'];
                        return $user['full_name'] ?? $user['Full_Name'] ?? $user['name'] ?? 'Unknown';
                    }
                    return $data['full_name'] ?? $data['Full_Name'] ?? $data['name'] ?? 'Unknown';
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to fetch user name for ID {$userId}: " . $e->getMessage());
            }
            return 'Unknown';
        });
    }
}

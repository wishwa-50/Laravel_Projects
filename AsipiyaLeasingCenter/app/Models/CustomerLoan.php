<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class CustomerLoan extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id';

    protected $fillable = [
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
        
    ];

    /**
     * Attributes to be appended to the model's array form.
     */
    protected $appends = [
        'lending_officer_name',
        'recovery_officer_name',
        'repayment_rate',
        'installment_count',
        'paid_installments',
        'unpaid_installments',
        'future_installments',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id', 'id');
    }

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id', 'id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'groups_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function comments()
    {
        return $this->hasMany(LoanComment::class, 'loan_id', 'id');
    }

    public function documents()
    {
        return $this->hasMany(LoanDocument::class, 'customer_loan_id', 'id');
    }

    public function installments()
    {
        return $this->hasMany(Installments::class, 'customer_loan_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(LoanLogs::class, 'customer_loan_id', 'id');
    }

    public function guarantors()
    {
        return $this->hasMany(LoanGuarantor::class, 'customer_loan_id', 'id');
    }

    public function productItem()
    {
        return $this->belongsTo(ProductHasItem::class, 'product_item_id', 'id');
    }

    public function otherCharges()
    {
        return $this->hasMany(LoanOtherCharges::class, 'customer_loan_id', 'id');
    }

    public function customerPayments()
    {
        return $this->hasMany(CustomerPayments::class, 'customer_loan_id', 'id');
    }

    /**
     * Synchronize calculated fields (arrears, today due) for this loan.
     */
    public function syncCalculatedFields()
    {
        $today = date('Y-m-d');

        $installments = $this->installments()
            ->where('status', 'pending')
            ->get();

        $arrearsAmount = 0;
        $todayDueAmount = 0;

        foreach ($installments as $ins) {
            $dueDate = \Carbon\Carbon::parse($ins->due_date)->format('Y-m-d');

            if ($dueDate < $today) {
                $arrearsAmount += (float)$ins->total_balance;
            }

            if ($dueDate == $today) {
                $todayDueAmount += (float)$ins->total_balance;
            }
        }

        $this->update([
            'arrears_amount' => round($arrearsAmount, 2),
            'today_due_amount' => round($todayDueAmount, 2),
            'last_calculated_at' => now(),
        ]);

        return $this;
    }

    /**
     * Calculate repayment rate based on installments due today or earlier.
     * Formula: SUM(installment_amount) / COUNT(installments) for installments where collection_date <= today.
     */
    public function getRepaymentRateAttribute()
    {
        $today = Carbon::now();
        // Filter installments where collection_date is on or before today
        $query = $this->installments()->whereDate('collection_date', '<=', $today);

        $count = $query->count();
        if ($count === 0) return 0;

        $totalAmount = $query->sum('ontime_payment_precentage');
        return (float) ($totalAmount / $count);
    }

    public function getInstallmentCountAttribute()
    {
        return $this->installments()->count();
    }

    public function getPaidInstallmentsAttribute()
    {
        return $this->installments()->where('paid_total', '>', 0)->count();
    }

    public function getUnpaidInstallmentsAttribute()
    {
        // Based on user logic: if collection_date > today it is arrears
        // Standard logic would be < today. Following user instruction.
        return $this->installments()
            ->where('paid_total', '<=', 0)
            ->whereDate('collection_date', '<', now())
            ->count();
    }

    public function getFutureInstallmentsAttribute()
    {
        // Pending installments (not arrears and not paid)
        return $this->installments()
            ->where('paid_total', '<=', 0)
            ->whereDate('collection_date', '>', now())
            ->count();
    }

    /**
     * Get the name of the user who created the loan.
     */
    public function getRecoveryOfficerNameAttribute()
    {
        return $this->getUserNameFromService($this->recovery_officer_id);
    }

    public function getLendingOfficerNameAttribute()
    {
        return $this->getUserNameFromService($this->lending_officer_id);
    }

    public function getCreatedByNameAttribute()
    {
        return $this->getUserNameFromService($this->created_by);
    }

    /**
     * Get the name of the user who last updated the loan.
     */
    public function getUpdatedByNameAttribute()
    {
        return $this->getUserNameFromService($this->updated_by);
    }

    /**
     * Get the name of the user who deleted the loan.
     */
    public function getDeletedByNameAttribute()
    {
        return $this->getUserNameFromService($this->deleted_by);
    }

    /**
     * Get the name of the user who disbursed the loan.
     */
    public function getDisbursedByNameAttribute()
    {
        return $this->getUserNameFromService($this->disbursed_user);
    }

    /**
     * Helper to fetch user name from AccountCenterService with caching.
     */
    private function getUserNameFromService($userId)
    {
        if (!$userId) return 'N/A';

        return \Illuminate\Support\Facades\Cache::remember('ac_user_name_' . $userId, 3600, function () use ($userId) {
            try {
                $service = app(\App\Services\AccountCenterService::class);
                $data = $service->getUserData($userId);

                if ($data) {
                    // Check according to Route.php pattern
                    if (isset($data['user']) && is_array($data['user']) && !empty($data['user'])) {
                        $user = is_array($data['user'][0]) ? $data['user'][0] : $data['user'];
                        return $user['full_name'] ?? $user['Full_Name'] ?? $user['name'] ?? 'Unknown';
                    }

                    // Fallback to possible top-level keys
                    return $data['full_name'] ?? $data['Full_Name'] ?? $data['name'] ?? 'Unknown';
                }
            } catch (\Exception $e) {
                Log::error("Failed to fetch user name for ID {$userId}: " . $e->getMessage());
            }
            return 'Unknown';
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLoan extends Model
{
    use HasFactory,SoftDeletes;

    protected $primaryKey = 'idcustomer_loan';

    protected $fillable = [
        'loan_no',
        'loan_type',
        'created_date_time',
        'approval_end_date_time',
        'disbursed_date_time',
        'created_user',
        'disbursed_user',
        'customer_idcustomer',
        'routs_idrouts',
        'center_idcenter',
        'groups_idgroups',
        'product_idproduct',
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
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id', 'id_route');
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
}

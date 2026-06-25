<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppSettings extends Model
{
    use HasFactory;

    protected $table = 'app_settings';

    protected $fillable = [
        'loan_disbursement_policy',
        'payment_backdate_status',
        'payment_backdate_max_days',
        'maximum_loans_for_customer',

        'first_installment_max_daily',
        'first_installment_max_weekly',
        'first_installment_max_monthly',

        'collector_account_transaction_mods',
        'cashier_account_transaction_mods',

        'collection_status_monday',
        'collection_status_tuesday',
        'collection_status_wednesday',
        'collection_status_thursday',
        'collection_status_friday',
        'collection_status_saturday',
        'collection_status_sunday',

        'customer_no_format_type',
        'customer_no_format_separator',
        'customer_no_format',
        'customer_no_format_auto_no',

        'loan_no_format_type',
        'loan_no_format_separator',
        'loan_no_format',
        'route_label',
        'collection_type',
        'allowed_cycle_days',
        'collection_date',
        'disbursement_transfer_mods',
        'loan_creation_show_officer_details',
        'loan_creation_show_product_details',

        'lc_show_product',
        'lc_show_product_item',
        'lc_show_loan_amount',
        'lc_show_loan_period',
        'lc_show_interest_rate',
        'lc_show_collection_period',
        'lc_show_config_grid',
        'lc_show_item_info',
        'customer_token_lengths',
        'loan_token_lengths',

        'lc_show_summary_capital',
        'lc_show_summary_interest',
        'lc_show_summary_sub_total',
        'lc_show_summary_installment_charges',
        'lc_show_summary_saving',
        'lc_show_summary_net_total',
        'lc_show_summary_installment_amount',
        'lc_show_summary_disbursement_charges',
        'lc_show_summary_disbursement_net',
    ];

    protected $casts = [
        'collector_account_transaction_mods' => 'array',
        'cashier_account_transaction_mods' => 'array',
        'disbursement_transfer_mods' => 'array',
        'allowed_cycle_days' => 'array',
        'collection_date' => 'array',
        'customer_token_lengths' => 'array',
        'loan_token_lengths' => 'array',
    ];


    public function histories()
    {
        return $this->hasMany(AppSettingsHistory::class);
    }
}

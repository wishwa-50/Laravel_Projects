<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceFixedAssetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceFixedAsset extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_fixed_asset';

    protected $fillable = [
        'branch_id',
        'grn_item_id',
        'item_id',
        'name',
        'sub_category_id',
        'qty',
        'cost_amount',
        'purchase_date',
        'depreciation_method',
        'life_time',
        'depreciation_amount',
        'last_depreciation_date',
        'gl_cost_id',
        'depreciation_id',
        'accumilated_depreciation_id',
        'accumilated_depreciation_amount',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'status',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
        'ref_no',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function fa_sub_category()
    {
        return $this->belongsTo(FinanceFixedAssetSubCategory::class, 'sub_category_id');
    }

    public function glCost()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_cost_id');
    }

    public function depreciations()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'depreciation_id');
    }

    public function accumilatedDepreciation()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'accumilated_depreciation_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function item()
    {
        return $this->belongsTo(FinanceProduct::class, 'item_id');
    }

    public function grn_item()
    {
        return $this->belongsTo(FinanceGoodsReceivedNoteDetail::class, 'grn_item_id');
    }
}

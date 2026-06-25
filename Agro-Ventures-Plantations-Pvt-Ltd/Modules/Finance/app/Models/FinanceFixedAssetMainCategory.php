<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceFixedAssetMainCategory extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */

    protected $table = 'finance_fixed_asset_main';

    protected $fillable = [
        'name',
        'disposal_controller',
        'disposal_income',
        'created_by',
        'created_date',
        'deleted_by',
    ];

    public function disposal_controller()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'disposal_controller');
    }

    public function disposal_income()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'disposal_income');
    }
}

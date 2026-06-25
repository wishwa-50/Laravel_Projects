<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class FinanceFixedAssetMainCategory extends Model
{
    use HasFactory, SoftDeletes;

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

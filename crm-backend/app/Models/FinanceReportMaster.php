<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceReportMaster extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'finance_report_masters';

    protected $fillable = [
        'report_name',
        'report_type',
        'report_category',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function details()
    {
        return $this->hasMany(FinanceReportDetail::class, 'report_id');
    }
}

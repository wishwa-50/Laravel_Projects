<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceReportDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'finance_report_details';

    protected $fillable = [
        'report_id',
        'category_id',
        'gl_id',
        'note_id',
    ];

    public function report()
    {
        return $this->belongsTo(FinanceReportMaster::class, 'report_id');
    }
}

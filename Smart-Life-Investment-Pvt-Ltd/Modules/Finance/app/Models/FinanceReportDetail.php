<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceReportDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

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

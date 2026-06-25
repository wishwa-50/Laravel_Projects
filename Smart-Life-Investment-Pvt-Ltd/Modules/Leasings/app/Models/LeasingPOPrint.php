<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingPOPrintFactory;

class LeasingPOPrint extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'po_code',
        'printed_date',
        'branch_id',
        'print_by',
    ];

    protected $table = 'leasing_p_o_prints';
    protected static function newFactory(): LeasingPOPrintFactory
    {
        //return LeasingPOPrintFactory::new();
    }
}

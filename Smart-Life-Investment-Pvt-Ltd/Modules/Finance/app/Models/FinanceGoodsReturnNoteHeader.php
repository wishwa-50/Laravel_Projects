<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceGoodsReturnNoteHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceGoodsReturnNoteDetail;
use Modules\Finance\app\Traits\Auditable;

class FinanceGoodsReturnNoteHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_goods_return_note_header';

    protected $fillable = [
        'bill_no',
        'branch_id',
        'supplier_id',
        'grn_should_return',
        'gl_account_credit',
        'reference',
        'reason',
        'tax_rate',
        'total_cost',
        'tax',
        'total_qty',
        'total_amount',
        'ref_no',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
    ];

    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id');
    }

    public function supplier(){
        return $this->belongsTo(FinanceSupplier::class,'supplier_id');
    }

    public function grn(){
        return $this->belongsTo(FinanceGoodsReceivedNoteHeader::class,'grn_should_return');
    }

    public function gl_account(){
        return $this->belongsTo(FinanceChartOfAccount::class,'gl_account_credit');
    }

    public function goods_return_note_details(){
        return $this->hasMany(FinanceGoodsReturnNoteDetail::class, 'grn_id', 'id');
    }

    public function created_by(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updated_by(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function deleted_by(){
        return $this->belongsTo(User::class,'deleted_by');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public static function generateReturnNoteNo()
    {
        $lastReturnNote = self::orderBy('id', 'desc')->first();
        if (!$lastReturnNote) {
            return 'RTN-00001';
        }
        $lastReturnNoteNumber = $lastReturnNote->bill_no;
        $lastReturnNoteNumber = substr($lastReturnNoteNumber, 4);
        $newReturnNoteNumber = 'RTN-' . str_pad($lastReturnNoteNumber + 1, 5, '0', STR_PAD_LEFT);
        return $newReturnNoteNumber;
    }

}

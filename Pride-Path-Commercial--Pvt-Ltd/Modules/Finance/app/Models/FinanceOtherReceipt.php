<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceOtherReceiptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceOtherReceipt extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_other_receipt';

    protected $fillable = [
        'branch_id',
        'receipt_no',
        'payment_method',
        'bank_id',
        'bank_account_id',
        'client_id',
        'gl_id',
        'amount',
        'description',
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

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function client()
    {
        return $this->belongsTo(FinanceCustomer::class, 'client_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function details()
    {
        return $this->hasMany(FinanceOtherReceiptDetail::class, 'receipt_id');
    }

    public static function generateReceiptNo()
    {
        $last_receipt_no = self::latest('receipt_no')->first();
        if ($last_receipt_no) {
            $receipt_no = (int) substr($last_receipt_no->receipt_no, 10) + 1;
        } else {
            $receipt_no = 1;
        }
        return 'OR-' . date('Ym') . '-' . str_pad($receipt_no, 4, '0', STR_PAD_LEFT);
    }
}

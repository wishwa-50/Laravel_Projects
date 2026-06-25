<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinancePettyCashReimbursementHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinancePettyCashReimbursementHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'from_branch_id',
        'to_branch_id',
        'bank_account_id',
        'ref_no',
        'description',
        'total_amount',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approve_status',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
    ];

    public function reimburse_details()
    {
        return $this->hasMany(FinancePettyCashReimbursementDetail::class, 'reimburse_header_id');
    }

    public function payment()
    {
        return $this->hasOne(FinancePettyCashPayment::class, 'reimburse_header_id');
    }

    public function created_user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    public function to_branch()
    {
        return $this->belongsTo(Branch::class, 'to_branch_id');
    }

    public function bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public static function voucherNo()
    {
        $last_voucher = self::latest('id')->first();
        if (!$last_voucher) {
            return 'PCR-' . date('Y') . '-0001';
        }
        $last_voucher_no = $last_voucher->voucher_no;
        $last_voucher_number = substr($last_voucher_no, -4);
        $new_voucher_number = intval($last_voucher_number) + 1;
        return 'PCR-' . date('Y') . '-' . str_pad($new_voucher_number, 4, '0', STR_PAD_LEFT);
    }
}

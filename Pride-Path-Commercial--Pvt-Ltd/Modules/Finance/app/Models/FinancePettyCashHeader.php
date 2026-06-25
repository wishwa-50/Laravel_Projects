<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinancePettyCashHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinancePettyCashHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'from_branch_id',
        'voucher_no',
        'petty_cash_gl_id',
        'description',
        'total_amount',
        'balance',
        'is_remberse',
        'ref_no',
        'payee',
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
        'remberse_by',
        'remberse_date',
    ];

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    public function petty_cash()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'petty_cash_gl_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function reimburse_user()
    {
        return $this->belongsTo(User::class, 'remberse_by');
    }

    public function petty_cash_details()
    {
        return $this->hasMany(FinancePettyCashDetail::class, 'petty_cash_header_id');
    }

    public static function voucherNo($id)
    {
        $last_voucher = self::where('from_branch_id', $id)->latest('id')->first();
        if (!$last_voucher) {
            return 'VC-' . date('Y') . '-0001';
        }
        $last_voucher_no = $last_voucher->voucher_no;
        $last_voucher_number = substr($last_voucher_no, -4);
        $new_voucher_number = intval($last_voucher_number) + 1;
        return 'VC-' . date('Y') . '-' . str_pad($new_voucher_number, 4, '0', STR_PAD_LEFT);
    }
}

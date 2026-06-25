<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceChartOfAccount extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_charts_of_accounts';

    protected $fillable = ['main_category_id', 'sub_category_id', 'category_id', 'gl_code', 'name', 'is_cash_bank', 'show_to_branch', 'amount', 'inter_branch'];

    public function main_category()
    {
        return $this->belongsTo(FinanceMainCategory::class, 'main_category_id', 'id');
    }
    
    public function sub_category()
    {
        return $this->belongsTo(FinanceSubCategory::class, 'sub_category_id', 'id');
    }
    
    public function category()
    {
        return $this->belongsTo(FinanceCategory::class, 'category_id', 'id');
    }

    public function supplier()
    {
        return $this->hasMany(FinanceSupplier::class, 'gl_id');
    }

    public function customer()
    {
        return $this->hasMany(FinanceCustomer::class, 'gl_id');
    }

    public function credit_debit_note()
    {
        return $this->hasMany(FinanceCreditDebitNoteDetail::class, 'gl_id');
    }

    public function journal_entries()
    {
        return $this->hasMany(FinanceJournalEntryDetail::class, 'gl_id');
    }

    public function petty_cash()
    {
        return $this->hasMany(FinancePettyCashHeader::class, 'petty_cash_gl_id');
    }

    public function branch()
    {
        return $this->hasOne(Branch::class, 'petty_cash_account');
    }

    public static function glCode($cat_id)
    {
        $catCode = FinanceCategory::find($cat_id)->code;
        $lastCode = self::where('category_id', $cat_id)->orderBy('id', 'desc')->first();
        if ($lastCode) {
            $lastCode = $lastCode->gl_code;
            $lastCode = (int)substr($lastCode, -4);
            $count = $lastCode;
        } else {
            $count = 0;
        }
        $code = $catCode . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        return $code;
    }

    public function branchToBranchGlAccount()
    {
        return $this->hasOne(FinanceBranchToBranchGlAccount::class, 'gl_id');
    }

    public function glTransaction()
    {
        return $this->hasMany(FinanceGlTransaction::class, 'gl_id');
    }
}

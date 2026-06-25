<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\Database\factories\BankBranchFactory;

class BankBranch extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['bank_id', 'bank_branch_code', 'bank_branch_name'];
    protected $table = 'bank_branches';

    public function bank(){
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function accounts(){
        return $this->hasMany(BankAccount::class, 'bank_branch', 'id');
    }

//    protected static function newFactory(): BankBranchFactory
//    {
//        //return BankBranchFactory::new();
//    }
}

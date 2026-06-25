<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Modules\Hr\Database\Factories\EmployeeBankAccountFactory;

class EmployeeBankAccount extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'employee_id',
        'bank_holder_name',
        'bank_id',
        'bank_branch_id',
        'bank_account_number',
        'bank_account_type',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bank_branch()
    {
        return $this->belongsTo(BankBranch::class, 'bank_branch_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }


}

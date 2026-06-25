<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChequeBookRegistry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'bank_id',
        'bank_branch_id',
        'account_id',
        'cheque_no',
        'status',
        'status_at',
    ];
    protected $table = 'cheque_book_registries';

    public function bank(){
        return $this->belongsTo(Bank::class, 'bank_id','id');
    }

    public function bankBranch(){
        return $this->belongsTo(BankBranch::class, 'bank_branch_id','id');
    }
    public function account(){
        return $this->belongsTo(BankAccount::class, 'account_id','id');
    }
}

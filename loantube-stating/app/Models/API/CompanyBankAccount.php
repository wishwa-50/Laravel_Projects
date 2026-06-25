<?php

namespace App\Models\API;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyBankAccount extends Model
{
    use HasFactory;

    protected $table = 'company_bank_accounts';

    // The primary key is 'Idbank'
    protected $primaryKey = 'Idbank';

    // Based on the table structure, it doesn't seem to have created_at / updated_at
    public $timestamps = false;

    protected $fillable = [
        'Bank_Type',
        'Bank_Name',
        'Account_Name',
        'Account_No',
        'Bank_Branch',
        'Account_Balance',
        'code',
        'type',
        'cashflow',
        'acc_type_group',
        'description',
        'User',
        'status',
        'primary_account',
        'tracking_no',
        'branch_id',
    ];
}

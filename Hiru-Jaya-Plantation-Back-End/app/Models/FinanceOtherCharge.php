<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceOtherCharge extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'finance_other_charges';

    protected $fillable = [
        'name',
        'model',
        'type',
        'amount',
        'gl_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}

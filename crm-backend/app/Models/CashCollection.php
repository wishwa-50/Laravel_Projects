<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CashCollection extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cash_register_id',
        'installment_payments',
        'full_payments',
        'total_collection',
        'total_cash_in_hand',
        'excess_cash',
    ];
    protected $table = 'cash_collections';

    protected static function newFactory()
    {
        //return CashCollectionFactory::new();
    }
}

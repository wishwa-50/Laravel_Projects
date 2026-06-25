<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CashierDelimitation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cash_collection_id',
        'count',
        'type',
        'value',
        'cash_blance',
    ];
    protected $table = 'cashier_delimitations';
    protected static function newFactory()
    {
        //return CashierDelimitationFactory::new();
    }
}

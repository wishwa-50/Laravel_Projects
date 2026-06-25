<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionTMP extends Model
{
    protected $table = 'collection_temp';
    protected $fillable = [
        'collector_name',
        'collection_date',
        'description',
        'amount',
        'entered_by'
    ];

    public function enteredBy(){
        return $this->belongsTo(User::class , 'entered_by');
    }
}

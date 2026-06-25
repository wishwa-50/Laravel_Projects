<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AuctionCompany extends Model
{
    /** @use HasFactory<\Database\Factories\AuctionFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'auction_companies';

    protected $fillable = [
        'name',  
        'contact_no_1',
        'contact_no_2',
        'contact_person',
        'address',       
        'note',     
    ];
}
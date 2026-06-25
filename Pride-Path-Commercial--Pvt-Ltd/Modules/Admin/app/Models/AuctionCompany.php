<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\AuctionCompanyFactory;

class AuctionCompany extends Model
{
    use UserActivityLogger, HasFactory;
    protected $fillable = [
        'company_name',
        'address',
        'mobile_no',
        'location',
    ];

    protected $table = 'auction_companies';
}

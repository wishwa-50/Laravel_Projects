<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\SeizerFactory;

class Seizer extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['nic_pass_dl_br','seizer_type','name','address','mobile_no','landline_no','remark'];
    protected $table = 'seizers';

//    protected static function newFactory(): SeizerFactory
//    {
        //return SeizerFactory::new();
//    }
}

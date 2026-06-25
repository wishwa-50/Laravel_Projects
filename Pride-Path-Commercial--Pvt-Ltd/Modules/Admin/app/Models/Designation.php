<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\DesignationFactory;

class Designation extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['designation','code','created_by','updated_by','deleted_by'];
    protected $table = 'designations';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

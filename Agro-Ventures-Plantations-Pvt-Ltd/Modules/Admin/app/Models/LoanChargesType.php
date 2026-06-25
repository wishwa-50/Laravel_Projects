<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\LoanChargesTypeFactory;

class LoanChargesType extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'loan_charge',
        'created_by',
        'deleted',
    ];
    protected $table = 'loan_charges_types';

    public function product(){
        return $this->hasMany(LoanChargesHasProducts::class, 'charges_type_id', 'id');
    }

}

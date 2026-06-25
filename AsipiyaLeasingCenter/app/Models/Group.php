<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    // use SoftDeletes; // Commenting out SoftDeletes as it was not explicitly in the insert logic of controller, but usually good to have if table supports it. 
    // However, to be safe with 'customer_group' table which might not have deleted_at, I will comment it unless I verify.
    // The user's provided snippet had SoftDeletes. I'll keep it but be cautious.
    use SoftDeletes;

    // Use the correct table name as per migration
    protected $table = 'groups';
    // Primary key is default 'id', so we can remove the explicit definition
    // protected $primaryKey = 'idCustomer_Group';

    protected $fillable = [
        'group_code',   // mapped from group_id/Group_No
        'name',         // mapped from Group Name
        'contact_no',   // mapped from Contact_no
        'leader_id',    // mapped from Leader_name (now a foreign key)
        'center_id',
        // 'branch_id', // Note: branch_id is not in the groups table migration
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public $timestamps = true; // Migration has timestamps()

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function groupCustomers()
    {
        return $this->hasMany(GroupHasCustomer::class, 'group_id');
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'group_has_customers', 'group_id', 'customer_id');
    }

    public function leader()
    {
        return $this->belongsTo(Customer::class, 'leader_id');
    }
}

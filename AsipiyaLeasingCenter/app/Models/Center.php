<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Http;

class Center extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'center_name',
        'center_code',
        'contact_no',
        'adress',
        'longitude',
        'latitude',
        'id_officer',
        'status',
        'customer_id',
        'route_id',
        'scheduled_date_time',
        'scheduled_end_time',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $appends = ['officer'];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }

    public function members()
    {
        return $this->hasManyThrough(GroupHasCustomer::class, Group::class);
    }

    public function activeLoans()
    {
        return $this->hasMany(CustomerLoan::class, 'center_id')->where('loan_status', 'active');
    }

    public function getOfficerAttribute()
    {
        if (!$this->id_officer) {
            return null;
        }

        try {
            $token = session('auth_token');
            $baseUrl = env('ACCOUNT_CENTER_BACKEND_URL');


            $request = Http::timeout(5);


            if ($token) {
                $request = $request->withHeaders([
                    'Authorization' => 'Bearer ' . $token
                ]);
            }
            $response = $request->get($baseUrl . '/api/microfinance/send-user-data-to-microfinance/' . $this->id_officer);

            // dd($response->json());
            if ($response->successful()) {
                return (object) $response->json();
            }
        } catch (\Exception $e) {
            // dd($e);
        }
        return null;
        // });
    }
}

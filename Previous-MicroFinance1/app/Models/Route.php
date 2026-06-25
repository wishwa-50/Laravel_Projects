<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Route extends Model
{
    use HasFactory;

    protected $table = 'routes';

    protected $primaryKey = 'id_route';

    protected $fillable = [
        'id_route',
        'route_name',
        'root_code',
        'id_officer',
        'branch_id',
        'collection_type',
        'collection_date',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['officer', 'branch'];

    // public function officer()
    // {
    //     return $this->belongsTo(User::class, 'id_officer');
    // }
    private function getTemporaryToken()
    {
        return Cache::remember('temp_api_token', 3600, function () {
            try {
                $loginResponse = Http::timeout(5)->post('https://accountcenterbackend.asipiya.com/api/auth/login', [
                    'email'    => 'sachinthanapiyumal97@gmail.com',
                    'password' => 'asipiya@#123',
                ]);
                // dd($loginResponse);

                if ($loginResponse->successful()) {
                // dd($loginResponse->json());

                    return $loginResponse->json()['accessToken'] ?? null;
                }
            } catch (\Exception $e) {
                // Fail silently
            }
            return null;
        });
    }

    public function getOfficerAttribute()
    {
        if (!$this->id_officer) {
            return null;
        }

        // try {
        //     $token = $this->getTemporaryToken();
        //     $baseUrl = 'https://accountcenterbackend.asipiya.com';
            
        //     $request = Http::timeout(5);
            
        //     if ($token) {
        //         $request = $request->withHeaders([
        //             'Cookie' => 'accessToken=' . $token
        //         ]);
        //     }
        //     $response = $request->get($baseUrl . '/api/microfinance/send-user-data-to-microfinance/' . $this->id_officer);


        //     if ($response->successful()) {
        //         return (object) $response->json();
        //     }
        // } catch (\Exception $e) {
        // }
        // return null;
        return Cache::remember('officer_' . $this->id_officer, 3600, function () {
            try {
                $token = $this->getTemporaryToken();
                $baseUrl = 'https://accountcenterbackend.asipiya.com';
                
                $request = Http::timeout(5);
                
                if ($token) {
                    $request = $request->withHeaders([
                        'Cookie' => 'accessToken=' . $token
                    ]);
                }
                $response = $request->get($baseUrl . '/api/microfinance/send-user-data-to-microfinance/' . $this->id_officer);


                if ($response->successful()) {
                    return (object) $response->json();
                }
            } catch (\Exception $e) {
            }
            return null;
        });
    }

    public function getBranchAttribute()
    {
        return Cache::remember('branch_' . $this->branch_id, 3600, function () {
            try {
                $response = Http::timeout(5)
                    ->get(rtrim(env('ACCOUNT_CENTER_BACKEND_URL', 'https://accountcenterserver.asipiya.com'), '/') . '/api/branches/' . $this->branch_id);

                if ($response->successful()) {
                    return (object) $response->json();
                }
            } catch (\Exception $e) {
                // Log error if needed: \Log::error('Failed to fetch branch: ' . $e->getMessage());
            }
            return null;
        });
    }

    public function centers()
    {
        return $this->hasMany(Center::class, 'route_id');
    }
}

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

    protected $primaryKey = 'id';

    protected $fillable = [
        'route_name',
        'root_code',
        'no_of_officers',
        'branch_id',
        'collection_type',
        'collection_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'no_of_officers' => 'integer',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['officers', 'branch', 'collection_day_name', 'collection_day_index', 'collection_day_full_name'];

    public function routeHasOfficers()
    {
        return $this->hasMany(RouteHasOfficer::class, 'route_id');
    }

    public function getOfficersAttribute()
    {
        // Get all officer IDs from the pivot table
        $officerIds = $this->routeHasOfficers->pluck('officer_id')->unique();

        if ($officerIds->isEmpty()) {
            return collect([]);
        }

        $cacheKey = 'route_officers_' . $this->id . '_' . $officerIds->sort()->join('_');

        if (\Illuminate\Support\Facades\Cache::has($cacheKey)) {
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($cached->isNotEmpty() || $officerIds->isEmpty()) {
                return $cached;
            }
            \Illuminate\Support\Facades\Cache::forget($cacheKey);
        }

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 3600, function () use ($officerIds) {
            $officers = collect([]);
            $service = app(\App\Services\AccountCenterService::class);

            foreach ($officerIds as $officerId) {
                try {
                    $data = $service->getUserData($officerId);

                    if ($data && (!isset($data['success']) || $data['success'] !== false)) {
                        $data['id'] = $officerId; // Ensure ID is available for frontend

                        // Append officer name from nested user data
                        if (isset($data['user']) && is_array($data['user']) && !empty($data['user'])) {
                            $user = $data['user'][0];
                            $data['officer_name'] = $user['full_name'] ?? $user['name'] ?? null;
                        }

                        $officers->push((object) $data);
                    }
                } catch (\Exception $e) {
                    // Continue if one fails
                }
            }
            return $officers;
        });
    }

    // Keep getOfficerAttribute for backward compatibility if needed, returning the first one

    public function getBranchAttribute()
    {
        return Cache::remember('branch_' . $this->branch_id, 3600, function () {
            try {
                $token = session('auth_token');
                $response = Http::timeout(5);

                if ($token) {
                    $response = $response->withHeaders([
                        'Authorization' => 'Bearer ' . $token
                    ]);
                }
                try {
                    $response = $response->get(rtrim(env('ACCOUNT_CENTER_BACKEND_URL')) . '/api/branches/' . $this->branch_id);
                } catch (\Throwable $th) {
                    throw $th;
                }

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
    public function getCollectionDateRawAttribute()
    {
        return $this->collection_date;
    }

    public function getCollectionDayNameAttribute()
    {
        if (empty($this->collection_date)) {
            return '';
        }

        if ($this->collection_date instanceof \Carbon\Carbon) {
            return $this->collection_date->format('l');
        }

        $val = strtolower((string) $this->collection_date);

        if (str_contains($val, 'mon')) return 'Monday';
        if (str_contains($val, 'tue')) return 'Tuesday';
        if (str_contains($val, 'wed')) return 'Wednesday';
        if (str_contains($val, 'thu')) return 'Thursday';
        if (str_contains($val, 'fri')) return 'Friday';
        if (str_contains($val, 'sat')) return 'Saturday';
        if (str_contains($val, 'sun')) return 'Sunday';

        return '';
    }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'route_id');
    }

    public function getCollectionDayFullNameAttribute()
    {
        if (empty($this->collection_date)) {
            return '';
        }

        if ($this->collection_date instanceof \Carbon\Carbon) {
            return $this->collection_date->format('l');
        }

        $val = strtolower((string) $this->collection_date);

        // Map week names
        $week = '';
        if (str_contains($val, 'first_week')) $week = 'First Week ';
        elseif (str_contains($val, 'second_week')) $week = 'Second Week ';
        elseif (str_contains($val, 'third_week')) $week = 'Third Week ';
        elseif (str_contains($val, 'fourth_week')) $week = 'Fourth Week ';

        return $week . $this->getCollectionDayNameAttribute();
    }

    public function getCollectionDayIndexAttribute()
    {
        if (empty($this->collection_date)) {
            return '';
        }

        if ($this->collection_date instanceof \Carbon\Carbon) {
            return $this->collection_date->format('N');
        }

        $val = strtolower((string) $this->collection_date);

        if (str_contains($val, 'mon')) return 1;
        if (str_contains($val, 'tue')) return 2;
        if (str_contains($val, 'wed')) return 3;
        if (str_contains($val, 'thu')) return 4;
        if (str_contains($val, 'fri')) return 5;
        if (str_contains($val, 'sat')) return 6;
        if (str_contains($val, 'sun')) return 7;

        return '';
    }
}

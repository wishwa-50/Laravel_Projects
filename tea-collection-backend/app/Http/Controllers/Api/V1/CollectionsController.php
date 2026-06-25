<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\FarmerCollectiosRequest;
use App\Http\Resources\Api\V1\FarmerCollectionResource;
use App\Models\Api\V1\FarmerCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CollectionsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::SHOW_COLLECTIONS->forRoleOrPermission(), only: ['index', 'show']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Get collections by session ID.
     */
    public function getCollectionsBySession($session_id)
    {
        try {

            $collections = FarmerCollection::where('vehicle_session_id', $session_id)->with('collectionDetails', 'farmer_location.farmer')->get();
            if ($collections->isEmpty()) {
                return responseError(__('message.no_collections_found'), Response::HTTP_NOT_FOUND);
            }
            return responseSuccess(FarmerCollectionResource::collection($collections));
        } catch (\Throwable $th) {
            Log::error('Failed to retrieve collections by session', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get collections by single farmer ID.
     */
    public function getCollectionsBySingleFarmer(FarmerCollectiosRequest $request)
    {
        try {
            $farmerId = $request->input('farmer_id');
            $dateRange = $request->input('date_range'); // "2025/08/01-2025/08/31"

            [$fromDate, $toDate] = explode('-', $dateRange);

            // Validate date format
            $fromDate = trim($fromDate); // "2025/08/01"
            $toDate = trim($toDate);     // "2025/08/31"

            $collections = FarmerCollection::with('collectionDetails', 'farmer_location.farmer')
            ->whereHas('farmer_location', fn($q) => $q->where('farmer_id', $farmerId))
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->get();

            // Check if collections are found
            if ($collections->isEmpty()) {
                return responseError(__('message.no_collections_found'), Response::HTTP_NOT_FOUND);
            }

            // Calculate totals
            $total_bags = $collections->sum('total_bags');
            $total_weight = $collections->sum('total_weight');
            $total_wet_weight = $collections->sum('total_wet_weight');
            $total_wet_bags = $collections->sum('total_wet_bags');
            $bag_weight     = $collections->sum('bag_weight');
            return responseSuccess([
                'total_bags' => $total_bags,
                'total_wet_weight' => $total_wet_weight,
                'total_wet_bags' => $total_wet_bags,
                'bag_weight' => $bag_weight,
                'total_weight' => $total_weight,
                'net_weight' => $total_weight - ($total_wet_weight+$bag_weight),
                'collections' => FarmerCollectionResource::collection($collections)
            ]);
        } catch (\Throwable $th) {
            Log::error('Failed to retrieve collections by farmer', ['error' => $th]);
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

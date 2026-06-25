<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\API\UserLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class UserLocationController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy_meters' => 'nullable|numeric',
            'altitude_meters' => 'nullable|numeric',
            'speed_mps' => 'nullable|numeric',
            'heading_degrees' => 'nullable|numeric',
            'recorded_at' => 'nullable|date',
            'is_mocked' => 'boolean',
            'device_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        try {
            $capturedAt = $request->input('recorded_at')
                ? Carbon::parse($request->input('recorded_at'))
                : Carbon::now();

            $location = UserLocation::create([
                'user_id' => $request->user()->id,
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'accuracy' => $request->input('accuracy_meters'),
                'altitude' => $request->input('altitude_meters'),
                'speed' => $request->input('speed_mps'),
                'heading' => $request->input('heading_degrees'),
                'is_mocked' => $request->input('is_mocked', false),
                'captured_at' => $capturedAt,
                'device_id' => $request->input('device_id'),
            ]);

            return response()->json([
                'message' => 'Location stored successfully',
                'data' => $location
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error', 'message' => $e->getMessage()], 500);
        }
    }
}

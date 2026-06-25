<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\API\MobileAppSetting;
use Illuminate\Http\JsonResponse;

class MobileAppSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = MobileAppSetting::first();

        if (!$settings) {
            return response()->json([
                'success' => false,
                'message' => 'Settings not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }
}

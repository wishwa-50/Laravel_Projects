<?php

namespace App\Http\Controllers;

use App\Services\NICService;
use Illuminate\Http\Request;
use Exception;

class NICController extends Controller
{
    protected NICService $nicService;

    public function __construct(NICService $nicService)
    {
        $this->nicService = $nicService;
    }

    /**
     * Decode NIC details
     * GET /decode-nic?nic=XXXXXXXXX
     */
    public function decode(Request $request)
    {
        $request->validate([
            'nic' => 'required|string'
        ]);

        try {
            $nic = $request->query('nic');
            $details = $this->nicService->getDetails($nic);

            return response()->json([
                'success' => true,
                'data' => $details
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}

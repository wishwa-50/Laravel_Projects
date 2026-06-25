<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function sendResponse($type, $message, $data, $code = 200)
    {
        return response()->json([
            'status' => $type,
            'message' => $message,
            'data' => $data,
            'statusCode' => $code,
        ], $code);
    }

    public function emptyResponse()
    {
        return (object)[];
    }
}

<?php

/**
 * success response
 *
 * @param [type] $data
 */
function responseSuccess($data, string $message = 'success', int $statusCode = 200): \Illuminate\Http\JsonResponse
{
    $response['status'] = 'success';
    $response['message'] = $message;
    if (! empty($data)) {
        $response['data'] = $data;
    }

    return response()->json($response, $statusCode);
}

/**
 * error response
 */
function responseError(string $message = 'error', int $statusCode = 500): \Illuminate\Http\JsonResponse
{
    $response['status'] = 'failed';
    $response['message'] = $message;

    return response()->json($response, $statusCode);
}

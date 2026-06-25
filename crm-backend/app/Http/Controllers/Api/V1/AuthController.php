<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
use App\Http\Requests\Api\V1\AuthRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Log;

class AuthController extends Controller
{
    /**
     * login
     */
    public function login(AuthRequest $request, User $user): JsonResponse
    {
        try {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $user->token = $user->createToken('auth-token')->plainTextToken;

                if (!Hash::check($request->password, $user->password)) {
                    return responseError(__('message.invalid_password'), Response::HTTP_OK);
                }

                return responseSuccess(new UserResource($user));
            } else {
                return responseError(__('message.user_not_found'), Response::HTTP_NOT_FOUND);
            }
        } catch (\Throwable $th) {
            return responseError($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            if (!$user) {
                return responseError('User not authenticated', Response::HTTP_UNAUTHORIZED);
            }

            // delete only the current token
            $user->currentAccessToken()->delete();

            return responseSuccess(__('message.logged_out_successfully'));
        } catch (\Throwable $th) {
            \Log::error('Logout failed: ' . $th->getMessage());
            return responseError($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function generateSSOToken(Request $request)
    {
        $user = $request->user();

        $payload = [
            'user_id' => $user->id,
            'exp' => now()->addMinutes(5)->timestamp,
        ];

        // Encrypt the payload
        $token = Crypt::encryptString(json_encode($payload));

        $ssoLink = config('services.second_project.url') . '/sso_login?token=' . urlencode($token);

        return response()->json([
            'success' => true,
            'sso_link' => $ssoLink
        ]);
    }
    public function authUserDetails(Request $request)
    {
        try {
            // dd($request);
            // return $request;
            $payload = json_decode(Crypt::decryptString($request->token), true);

            if (!$payload || !isset($payload['user_id'])) {
                return response()->json(['error' => 'Invalid token'], 401);
            }

            $user = User::find($payload['user_id']);

            $bearertoken = $user->createToken('auth-token')->plainTextToken;

            if (!$user) {
                return response()->json(['error' => 'User not found'], 401);
            }

            return response()->json([
                'role' => $user->getRoleNames()->first(),
                'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                'user' => $user,
                'avatar' => $user->avatar,
                'token' => $bearertoken,
            ]);
        } catch (\Throwable $th) {
            Log::error('auth user details failed', ['error' => $th]);

            return response()->json(['error' => $th->getMessage()], 500);
        }
    }


}

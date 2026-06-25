<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\AuthRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * login
     */
    public function login(AuthRequest $request): JsonResponse
    {
        try {
            $user = User::with('device')->where('email', $request->email)
                ->where('status', UserStatus::ACTIVE)
                ->first();

            if (! $user) {
                return responseError(__('message.user_not_found'), Response::HTTP_NOT_FOUND);
            }

            if (! Hash::check($request->password, $user->password)) {
                return responseError(__('message.invalid_password'), Response::HTTP_OK);
            }

            // Detect client type (web or mobile)
            $clientType = $request->header('X-Client-Type'); // Prefer custom header

            if (! $clientType) {
                $userAgent = strtolower($request->userAgent());
                if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'android') || str_contains($userAgent, 'iphone')) {
                    $clientType = 'mobile';
                } else {
                    $clientType = 'web';
                }
            }

            // If user has a registered device, check
            $device = $user->device()->active()->first();

            $clientUserDevice = $request->header('X-Device-ID'); // Prefer custom header

            if ($clientType == 'mobile' && $device->device_id != $clientUserDevice) {
                return responseError(__('message.device_mismatch'), Response::HTTP_FORBIDDEN);

            }

            // Restrict login based on user_type
            if ($user->user_type->value !== $clientType) {

                return responseError(
                    __('message.you_are_not_allowed_to_login_from', [
                        'client' => $clientType,
                        'type' => $user->user_type->value,
                    ]),
                    Response::HTTP_FORBIDDEN
                );
            }

            // Create token
            $token = $user->createToken('auth-token')->plainTextToken;

            // Optional: update last login info
            $user->update([
                'last_login_device' => $clientType,
                'last_login_at' => now(),
                'app_version' => $request->header('X-App-Version') ?? '0.0.1',
            ]);

            return responseSuccess([
                'token' => $token,
                ...(new UserResource($user))->toArray(request()),
            ]);
        } catch (\Throwable $th) {
            return responseError($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendResponse(
                false,
                'Validation Error',
                $validator->errors(),
                422,
            );
        }

        $user = User::where('email', $request->email)
            ->whereHas('userDetails', function ($q) {
                $q->whereHas('designation', function ($q2) {
                    $q2->where('code', 'FDO');
                });
            })
            ->first();


        if (!$user) {
            return $this->sendResponse(
                false,
                'Invalid credentials!',
                $this->emptyResponse(),
                401,
            );
        }

        if (Hash::check($request->password, $user->password)) {
            $token = $user->createToken('clientapp')->plainTextToken;

            return $this->sendResponse(
                true,
                'Login success!',
                [
                    'accessToken' => $token,
                    'user' => $user,
                ],
            );
        }

        return $this->sendResponse(
            false,
            'Invalid credentials!',
            $this->emptyResponse(),
            401,
        );
    }

    public function account(Request $request)
    {
        return $this->sendResponse(
            true,
            'Login success!',
            $request->user(),
        );
    }
}

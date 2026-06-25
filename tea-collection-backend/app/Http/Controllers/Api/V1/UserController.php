<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Resources\Api\V1\UserCollection;
use App\Http\Resources\Api\V1\UserResourceData;
use App\Models\User;
use App\Services\Api\V1\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_USER->forRoleOrPermission(), only: ['store']),
            new Middleware(Permission::SHOW_USER->forRoleOrPermission(), only: ['index', 'show']),
            new Middleware(Permission::UPDATE_USER->forRoleOrPermission(), only: ['update']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, UserService $userService)
    {
        try {
            $users = $userService->filter($request->all());

            return responseSuccess(new UserCollection($users));
        } catch (\Throwable $th) {
            Log::error('Province show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request, UserService $userService): JsonResponse
    {
        DB::beginTransaction();
        try {
            $user = $userService->create($request->validated());
            DB::commit();

            return responseSuccess(new UserResourceData($user));
        } catch (\Throwable $th) {
            Log::error('User creation failed', ['error' => $th]);
            DB::rollBack();
            // dd($th);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $user = User::with('locations')->find($id);

            if (! $user) {
                return responseError(__('message.user_not_found'), Response::HTTP_NOT_FOUND);
            }

            return responseSuccess(new UserResourceData($user->load('designation', 'warehouses')));
        } catch (\Throwable $th) {
            Log::error('User show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUserRequest $request, UserService $userService, string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id); // safer than find()

            $validatedData = $request->validated();

            $user = $userService->update( $user, $validatedData);

            DB::commit();

            return responseSuccess(new UserResourceData($user->load('designation', 'warehouses')));
        } catch (\Throwable $th) {
            Log::error('Farmer update failed', ['error' => $th]);
            DB::rollBack();

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

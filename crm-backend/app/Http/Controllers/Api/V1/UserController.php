<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\Api\V1\UserCollection;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Requests\Api\V1\StoreUserRequest;
use Illuminate\Http\Request;
use App\Services\Api\V1\UserService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use App\Enums\UserStatus;
use Throwable;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, UserService $userService)
    {
        try {
            $users = $userService->filter($request->all());

            return responseSuccess(new UserCollection($users));
        } catch (Throwable $th) {
            Log::error('Users show failed', ['error' => $th]);

            return responseError(__('Users not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request, UserService $userService)
    {

        DB::beginTransaction();
        try {
            // $user = $userService->create(
            //     $request->validated(),
            //     $request->file('photo')
            // );
            // if($request->role == 'Branch Manager' && !empty($request->branch_id)){
            //     return responseError('Cannot assign branch to branch manager at creation');
            // }

            // if($request->role != 'Branch Manager' && empty($request->branch_id)){
            //     return responseError('Branch is required for non branch manager users');
            // }

            $user = $userService->create($request->validated());
            DB::commit();

            return responseSuccess(new UserResource($user));
        } catch (Throwable $th) {
            Log::error('User creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__($th->getMessage()), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $user = User::findOrFail($id);

            return responseSuccess(new UserResource($user));
        } catch (Throwable $th) {
            Log::error('User show failed', ['error' => $th]);

            return responseError(__('User not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUserRequest $request, UserService $userService, string $id)
    {

        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);
            $user = $userService->update($user, $request->validated());
            DB::commit();

            return responseSuccess(new UserResource($user));
        } catch (Throwable $th) {
            Log::error('User update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function approve_user($id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);

            if ($user->status === UserStatus::REJECTED->value) {
                return responseError('Cannot approve a rejectd user');
            }

            elseif ($user->status === UserStatus::ACTIVE->value) {
                return responseError('User is already approved');
            }

            $user->status = UserStatus::ACTIVE->value;
            $user->save();
            DB::commit();

            return responseSuccess(new UserResource($user));
        } catch (Throwable $th) {
            Log::error('User approval failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('User approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function reject_user($id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);

            if ($user->status === UserStatus::REJECTED->value) {
                return responseError('User is already rejected');

            }
            elseif ($user->status === UserStatus::ACTIVE->value) {
                return responseError('Cannot reject an active user');
            }

            $user->status = UserStatus::REJECTED->value;
            $user->save();
            DB::commit();

            return responseSuccess(new UserResource($user));
        } catch (Throwable $th) {
            Log::error('User approval failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('User approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_user($id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);

            // if ($user->status !== UserStatus::REJECTED->value) {
            //     return responseError('Only rejected users can be deleted');
            // }

            $user->delete();
            DB::commit();

            return responseSuccess(__('User deleted successfully'));
        } catch (Throwable $th) {
            Log::error('User deletion failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('User deletion failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_status(){
        return responseSuccess(
            collect(UserStatus::cases())->map(fn($status)=>[
                'name'=>$status->value,
                ])
        );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Api\V1\RoleService;
use App\Http\Resources\Api\V1\RoleCollection;
use App\Http\Resources\Api\V1\RoleResource;
use App\Http\Requests\Api\V1\StoreRoleRequest;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Throwable;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, RoleService $roleService)
    {
        try {
            $roles = $roleService->filter($request->all());

            return responseSuccess(new RoleCollection($roles));
        } catch (Throwable $th) {
            Log::error('Users show failed', ['error' => $th]);

            return responseError(__('Roles not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request, RoleService $roleService)
    {
        DB::beginTransaction();
        try {
            $role = $roleService->create($request->validated());
            DB::commit();

            return responseSuccess(new RoleResource($role));
        } catch (Throwable $th) {
            dd($th);
            Log::error('Role creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('Role Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $role = Role::findOrFail($id);
            return responseSuccess(new RoleResource($role));

        } catch (Throwable $th) {
            Log::error('User show failed', ['error' => $th]);

            return responseError(__('User not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreRoleRequest $request, RoleService $roleService, string $id)
    {
        DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);
            $role = $roleService->update($role, $request->validated());
            DB::commit();

            return responseSuccess(new RoleResource($role));
        } catch (Throwable $th) {
            Log::error('Role update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_role(RoleService $roleService, $id)
    {
        DB::beginTransaction();
        try {
            $role = Role::findById($id);
            $hasAssignments = DB::table('model_has_roles')->where('role_id', $role->id)->exists();

            if ($hasAssignments) {
                return responseError(
                    'Cannot delete role assigned to users',
                    Response::HTTP_BAD_REQUEST
                );
            }
            $roleService->delete($role);
            DB::commit();

            return responseSuccess(__('Role deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Role delete failed', ['error' => $th->getMessage()]);
            return responseError(__('Delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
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

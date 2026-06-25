<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\CreateUserRoleRequest;
use Modules\Admin\app\Http\Requests\UpdateUserRoleRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;

class CreateUserRoleController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-user_roles-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-user_roles-view|admin-common-user_roles-update|admin-common-user_roles-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-user_roles-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-user_roles-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $superAdminRoleId = Role::where('name', 'super_admin')->first()->id;
            if ($request->ajax()) {
                if (\auth()->user()->hasRole('super_admin')) {
                    $data = Role::with('permissions');
                } else {
                    $data = Role::where('id', '!=', $superAdminRoleId)->with('permissions');
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-user_roles-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-common-user_roles-delete')) {
                            $buttons .= ' <button class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.common.province.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $permissions = $this->BuildPermissionTree();
            return view('admin::common.user.user_role', compact('permissions'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function BuildPermissionTree()
    {
        try {
            $permissions = Permission::all();
            $permission_categories = [];
            foreach ($permissions as $permission) {

                $name = explode('-', $permission->name);

                $main = $name[0];
                $key = $name[1];
                $parent = $name[2];
                $child = $name[3];

                if (!array_key_exists($key, $permission_categories)) {
                    if (!array_key_exists($parent, $permission_categories)) {
                        $permission_categories[$main][$key][$parent][] = [
                            'id' => $permission->id,
                            'name' => $child
                        ];
                    } else {
                        array_push($permission_categories[$main][$key][$parent], [
                            'id' => $permission->id,
                            'name' => $child
                        ]);
                    }
                } else {
                    if (!array_key_exists($parent, $permission_categories)) {
                        $permission_categories[$main][$key][$parent][] = [
                            'id' => $permission->id,
                            'name' => $child
                        ];
                    } else {
                        if (!isset($permission_categories[$main][$key][$parent])) {
                            $permission_categories[$main][$key][$parent] = [];
                        }
                        // Use array_push to add the permission
                        array_push($permission_categories[$main][$key][$parent], [
                            'id' => $permission->id,
                            'name' => $child
                        ]);
                    }
                }
            }
            return $permission_categories;
        } catch (\Throwable $th) {
            dd($th);
        }
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateUserRoleRequest $request): \Illuminate\Http\JsonResponse
    {

        // dd($request->all());
         ini_set('memory_limit', '6096M');
        DB::beginTransaction();
        try {

            $role = Role::create(['name' => $request->user_role]);
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
            // dd($role);
            DB::commit();
            return response()->json(['message' => 'User Role Created Successfully !', 'status' => true]);
        } catch (\Throwable $th) {

            DB::rollBack();
            return response()->json([$th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return ([
            'role' => $role,
            'role_permissions' => $rolePermissions,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        ini_set('memory_limit', '6096M');
        // dd($request->all());
        DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);

            if ($request->filled('user_role')) {
                $role->name = $request->user_role;
                $role->save();
            }

            // if (Role::where('name', $request->editName)->first()) {
            //     $role->name = $request->user_role;
            //     $role->update();
            // }

            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);

            session()->flash('success', 'Role updated!');
            DB::commit();
            return response()->json(['message' => 'User Role Updated Successfully !', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Something went wrong, Please check with your admin', 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}

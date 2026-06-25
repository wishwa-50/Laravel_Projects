<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Traits\NICDecoder;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\UserDetails;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;

class UserDetailsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-user-view|admin-common-user-update|admin-common-user-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-user-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-user-delete', ['only' => ['destroy']]);
    }

    use NICDecoder;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $superAdminRoleId = Role::where('name', 'super_admin')->first()->id;
            if ($request->ajax()) {
                if (\auth()->user()->hasRole('super_admin')) {
                    $data = User::whereNotIn('id', [1])->with('userDetails', 'roles', 'userDetails.designation', 'branch', 'branches');
                } else {
                    $data = User::whereNotIn('id', [1])->whereDoesntHave('roles', function ($query) use ($superAdminRoleId) {
                        $query->where('id', $superAdminRoleId);
                    })
                        ->with('userDetails', 'roles', 'userDetails.designation', 'branch', 'branches')
                        ->where('branch_id', auth()->user()->branch_id ?? '');
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initials', function ($user) {
                        $image = '';
                        $image .= '<label class="form-check-label d-flex align-items-center" for="anna-adame">';
                        $image .= '<span class="flex-shrink-0">';
                        $image .= '<img src="' . asset('images/' . $user->avatar) . '" alt="" class="avatar-xxs rounded-circle enlarge-on-hover" />';
                        $image .= '</span>';
                        $image .= '<span class="flex-grow-1 ms-2">' . $user->name . '</span>';
                        $image .= '</label>';
                        return $image ?? '';
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->updated_at ?? $data->created_at;
                    })
                    ->addColumn('role', function ($user) {
                        $roles = $user->roles->pluck('name')->map(function ($role) {
                            return '<span class="badge bg-success text-center">' . $role . '</span>';
                        })->implode(' ');

                        return $roles ?? '';
                    })
                    ->addColumn('branches', function ($user) {
                        $branches = $user->branches->pluck('name')->map(function ($branch) {
                            return '<span class="badge bg-info text-center">' . $branch . '</span>';
                        })->implode(' ');

                        return $branches ?? '';
                    })
                    ->addColumn('designation', function ($data) {
                        return $data->userDetails->designation->designation ?? '';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';

                        $loggedInUserId = Auth::id();
                        if (auth()->user()->can('admin-common-user-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show btnView m-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-common-user-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-common-user-delete')) {
                            if ($data->id !== $loggedInUserId) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete m-1" onclick="handleDelete(\'' . route('admin.users.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['designation', 'role', 'action', 'name_with_initials','branches'])
                    ->make(true);
            }
            if (\auth()->user()->hasRole('super_admin')) {
                $roles = Role::all();
                $branches = Branch::all();
            } else {
                $roles = Role::where('id', '!=', $superAdminRoleId)->get();
                $branches = Branch::where('id', \auth()->user()->branch_id)->get();
            }
            $designations = Designation::all();
            return view('admin::common.user.index', compact('roles', 'designations', 'branches'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
    public function store(StoreUserRequest $request)
    {

        DB::beginTransaction();
        try {
            $avatarName = "";
            if (request()->has('avatar')) {
                $avatar = request()->file('avatar');
                $avatarName = time() . '.' . $avatar->getClientOriginalExtension();
                $avatarPath = public_path('/images/users/');
                $avatar->move($avatarPath, $avatarName);
            }

            $user = User::create([
                'name' => $request->name_with_initials,
                'email' => $request->email,
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make($request->password),
                'avatar' => 'users/' . $avatarName,
                'branch_id' => $request->branch_id[0]??"",
                'created_by' => auth()->user()->id
            ]);

            $role = Role::where('id', $request->roles)->get();
            $user->assignRole($role);

            $user->userDetails()->create([
                'full_name' => $request->full_name,
                'nic' => $request->nic,
                'contact_no' => $request->contact_no,
                'dob' => $request->dob,
                'address' => $request->address,
                'designation_id' => $request->designation_id,
                'joining_date' => $request->joining_date,
                'created_by' => auth()->user()->id
            ]);
            $user->branches()->sync($request->branch_id);
            DB::commit();
            return response()->json(['message' => 'User Created Successfully', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Something went wrong. Contact your admin.', 'status' => false], 500);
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
        return User::with('userDetails', 'userDetails.designation')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::with('userDetails', 'userDetails.designation')->findOrFail($id);

        DB::beginTransaction();
        try {
            $avatarName = "";
            if (request()->has('avatar')) {
                $avatar = request()->file('avatar');
                $avatarName = time() . '.' . $avatar->getClientOriginalExtension();
                $avatarPath = public_path('/images/users/');
                $avatar->move($avatarPath, $avatarName);
                $user->avatar = 'users/' . $avatarName;
            } else {
                $user->avatar = $user->avatar;
            }

            $user->name = $request->name_with_initials;
            $user->email = $request->email;
            $user->branch_id = $request->branch_id[0]??"";

            if (isset($request->password))
                $user->password = Hash::make($request->password);

            $role = Role::where('id', $request->roles)->get();
            $user->syncRoles($role);
            $user->update();

            if (!$user->userDetails()->first()) {
                $userDetails = UserDetails::updateOrCreate([
                    'user_id' => $id,
                ], [
                    'full_name' => $request->full_name,
                    'nic' => $request->nic,
                    'contact_no' => $request->contact_no,
                    'dob' => $request->dob,
                    'address' => $request->address,
                    'designation_id' => $request->designation_id,
                    'joining_date' => $request->joining_date,
                    'created_by' => auth()->user()->id
                ]);
            } else {
                $user->userDetails()->update([
                    'full_name' => $request->full_name,
                    'nic' => $request->nic,
                    'contact_no' => $request->contact_no,
                    'dob' => $request->dob,
                    'address' => $request->address,
                    'designation_id' => $request->designation_id,
                    'joining_date' => $request->joining_date,
                    'updated_by' => auth()->user()->id
                ]);
            }
            $user->branches()->sync($request->branch_id);
            DB::commit();
            if ($user)
                return response()->json(['message' => 'User Updated Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Something went wrong. Contact your admin. ' . $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'Cannot delete this record because it is referenced by other records.',
                    'status' => false
                ], 500);
            }
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function auth_user_branch(Request $request){
        try {
            $user = Auth::user();
            $user->branch_id = $request->branch_id;
            $user->save();
            return redirect()->back()->with('status', 'Branch updated successfully!');
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}

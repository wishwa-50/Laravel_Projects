<?php

namespace App\Http\Controllers\Api\V1\HRM;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\BankBranch;
use App\Models\Branch;
use App\Models\Designation;
use App\Models\Module;
use App\Models\User;
use App\Models\UserDetails;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\HRM\Company;
use App\Models\HRM\Department;
use App\Http\Requests\Api\V1\HRM\EmployeeChangePasswordRequest;
use App\Http\Requests\Api\V1\HRM\EmployeeRequest;
use App\Models\HRM\Category;
use App\Models\HRM\Employee;
use App\Models\HRM\EpfRate;
use App\Models\HRM\Grade;
use App\Models\HRM\PayrollList;
use App\Models\HRM\Shift;
use App\Models\SalesPersonHasHierarchy;
use App\Services\Api\V1\SalesPersonService;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-employee-employee-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-employee-employee-create', ['only' => ['store']]);
        $this->middleware('permission:hr-employee-employee-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-employee-employee-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Employee::with('company', 'designation', 'department','address', 'user', 'salary')
                ->when(request()->has('company_id'), function ($query) {
                    $query->where('company_id', request()->company_id);
                })
                ->when(request()->has('branch_id'), function ($query) {
                    $query->where('branch_id', request()->branch_id);
                })
                ->when(request()->has('department_id'), function ($query) {
                    $query->where('department_id', request()->department_id);
                })
                ->when(request()->has('designation_id'), function ($query) {
                    $query->where('designation_id', request()->designation_id);
                })
                ->when(request()->has('status'), function ($query) {
                    $query->where('status', request()->status);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request, SalesPersonService $salesPersonService)
    {
        DB::beginTransaction();
        try {
            $data = Arr::except($request->validated(), ['image']);

            if ($request->has('image') && $request->has('image_name')) {
                $originalName = $request->image_name;
                $base64File = $request->image;
                $decodedFile = base64_decode($base64File);
                $filename = time() . '_' . $originalName;
                $path = 'public/hr/employee/avatar/' . $filename;
                Storage::put($path, $decodedFile);
                $data['image'] = $path;
            }
            $data['name_with_emp_no'] = $request->emp_no.' - '.$request->name_with_initials;
            $data['company_id'] = 2;
            $data['module_id'] = 2;
            $employee = Employee::create($data);

            //this section create salesperson record for this employee
            if ($request->reporting_sales_person_hierarchy_id) {
                $reporting_sales_person_hierarchy = SalesPersonHasHierarchy::findOrFail($request->reporting_sales_person_hierarchy_id);
                if ($reporting_sales_person_hierarchy->branch_id != $request->branch_id) {
                    return responseError('Reporting sales person is in different branch', Response::HTTP_BAD_REQUEST);
                }
            }

            // $salesPerson = $salesPersonService->create($request->validated());
            $salesPersonService->create($request->validated());
            //end salesperson creation


            
            if ($request->isUser && $request->role_id) {
                $input['name'] = $request->name_with_initials;
                $input['email'] = $request->email;
                $input['password'] = Hash::make($request->password);
                $input['avatar'] = $path ?? null;
                $input['branch_id'] = $request->branch_id;
                $input['company_id'] = 2;
                $input['module_id'] = 2;
                $input['employee_id'] = $employee->id;
                $input['created_by'] = Auth::user()->id;

                $user = User::where('email', $request->email)->first();
                if ($user) {
                    $user->employee_id = $employee->id;
                    $user->save();
                } else {
                    $user = User::create($input);
                    $user->assignRole($request->role_id);

                    $user_details = UserDetails::create([
                        'full_name' => $request->name,
                        'nic' => $request->nic,
                        'contact_no' => $request->contact_no,
                        'dob' => $request->dob,
                        'address' => '',
                        'designation_id' => $request->designation_id,
                        'joining_date' => $request->doj,
                        'created_by' => Auth::user()->id,
                        'user_id' => $user->id,
                    ]);
                }
            }

            DB::commit();
            return response()->json($employee, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return $employee->load('designation', 'education.education', 'experience', 'bank_account', 'document', 'salary', 'salary_additions', 'emergency_person.relationship', 'facilitate.facilitate', 'life_cycle.event_type', 'leaves.leaveAllocationDetails.leave_type');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, Employee $employee)
    {
        DB::beginTransaction();
        try {
            if ($request->tab_name == 'basic') {
                $data = $request->except(['password', 'tab_name']);

                if ($request->has('image') && $request->has('image_name')) {
                    $originalName = $request->image_name;
                    $base64File = $request->image;
                    $decodedFile = base64_decode($base64File);
                    $filename = time() . '_' . $originalName;
                    $path = 'public/hr/employee/avatar/' . $filename;
                    Storage::put($path, $decodedFile);
                    $data['image'] = $path;
                }
                $data['name_with_emp_no'] = $request->emp_no.' - '.$request->name_with_initials;
                $result = $employee->update($data);

                if ($request->isUser && !$employee->user) {
                    $input['name'] = $request->name_with_initials;
                    $input['email'] = $request->email;
                    $input['password'] = Hash::make($request->password);
                    $input['avatar'] = $path ?? null;
                    $input['branch_id'] = $request->branch_id;
                    $input['created_by'] = Auth::user()->id;
                    $input['company_id'] = 2;
                    $input['module_id'] = 2;

                    $user = User::where('email', $request->email)->first();
                    if ($user) {
                        $user->employee_id = $employee->id;
                        $user->save();
                    } else {
                        $user = User::create($input);
                        $user->assignRole($request->role_id);

                        $user_details = UserDetails::create([
                            'full_name' => $request->name,
                            'nic' => $request->nic,
                            'contact_no' => $request->contact_no,
                            'dob' => $request->dob,
                            'address' => '',
                            'designation_id' => $request->designation_id,
                            'joining_date' => $request->doj,
                            'created_by' => Auth::user()->id,
                            'user_id' => $user->id,
                        ]);
                    }
                } elseif ($request->isUser && $employee->user) {
                    $employee->user->update([
                        'name' => $request->name_with_initials,
                        'email' => $request->email,
                        'avatar' => $path ?? $employee->user->avatar,
                        'branch_id' => $request->branch_id,
                        'company_id' => 2,
                        'module_id' => 2,
                    ]);

                    $user_details = UserDetails::where('user_id', $employee->user->id)->first();
                    $user_details->update([
                        'full_name' => $request->name,
                        'nic' => $request->nic,
                        'contact_no' => $request->contact_no,
                        'dob' => $request->dob,
                        'address' => '',
                        'designation_id' => $request->designation_id,
                        'joining_date' => $request->doj,
                        'updated_by' => Auth::user()->id,
                    ]);
                }
            }

            if ($request->tab_name == 'address') {
                $data = $request->except(['tab_name']);

                $result = $employee->address()->updateOrCreate([], $data);

                if ($result->wasRecentlyCreated) {
                    $result->update(['created_by' => Auth::id()]);
                } else {
                    $result->update(['updated_by' => Auth::id()]);
                }
            }

            if ($request->tab_name == 'education') {
                $data = $request->except(['tab_name']);

                $result = $employee->education()->create($data);

                if ($result->wasRecentlyCreated) {
                    $result->update(['created_by' => Auth::id()]);
                } else {
                    $result->update(['updated_by' => Auth::id()]);
                }

            }

            DB::commit();
            return response()->json($result, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            $employee->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employeeBasicDetailsDropdowns()
    {
        try {
            $departments = Department::all();
            $designations = Designation::where('status', 1)->get();
            $roles = Role::whereNot('name', 'Super Admin')->get();
            $companies = Company::where('status', 1)->get();
            $modules = Module::where('status', 1)->get();
            $supervisors = Employee::with('designation')->where('status', 1)->get();
            $branches = Branch::all();
            $categories = Category::where('status', 1)->get();
            $grades = Grade::where('status', 1)->get();
            $shifts = Shift::where('status', 1)->get();

            return response()->json([
                'departments' => $departments,
                'designations' => $designations,
                'roles' => $roles,
                'supervisors' => $supervisors,
                'branches' => $branches,
                'categories' => $categories,
                'grades' => $grades,
                'shifts' => $shifts,
                'companies' => $companies,
                'modules' => $modules,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function emp_no()
    {
        try {
            $emp_no = Employee::emp_no();
            return response()->json($emp_no, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employeeBankDetailsDropdowns()
    {
        try {
            $banks = Bank::all();
            $bank_branches = BankBranch::all();

            return response()->json([
                'banks' => $banks,
                'bank_branches' => $bank_branches,
            ], 200);

        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function branchManagers()
    {
        try {
            $managers = Employee::whereHas('role', function ($query) {
                $query->where('name', 'Branch Manager');
            })->get();
            return $managers;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function change_password(EmployeeChangePasswordRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $employee = Employee::find($id);
            $data = $request->except(['password_confirmation']);
            $result = $employee->update($data);

            if ($employee->isUser) {
                $password = Hash::make($request->password);
                $employee->user->update(['password' => $password]);
            }

            DB::commit();
            return response()->json($result, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

}

<?php

namespace App\Http\Controllers\Api\V1\HRM;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\City;
use App\Models\Api\V1\District;
use App\Models\Api\V1\Province;
use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\HRM\Company;
use App\Models\HRM\Department;
use App\Models\Designation;


use App\Models\Gender;
use App\Models\Module;

use App\Models\Relationship;
use App\Models\HRM\Category;
use App\Models\HRM\EventType;
use App\Models\HRM\FileType;
use App\Models\HRM\Grade;
use App\Models\HRM\HolidayType;
use App\Models\HRM\InterviewType;
use App\Models\HRM\Location;
use App\Models\HRM\SalaryType;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CommonController extends Controller
{
    public function companies()
    {
        try {
            $companies = Company::where('id', 2);
            return response()->json($companies);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function modules()
    {
        try {
            $modules = Module::where('id', 2);
            return response()->json($modules);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function permissions()
    {
        try {
            $permissions = Permission::all();
            return response()->json($permissions);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function designations()
    {
        try {
            $designations = Designation::all();
            return response()->json($designations);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function roles()
    {
        try {
            $roles = Role::whereNot('name', 'Super Admin')->get();
            return response()->json($roles);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function genders()
    {
        try {
            $genders = Gender::all();
            return response()->json($genders);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function categories()
    {
        try {
            $categories = Category::all();
            return response()->json($categories);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function grades()
    {
        try {
            $grades = Grade::all();
            return response()->json($grades);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function qualification_types()
    {
        try {
            $qualification_types = Education::all();
            return response()->json($qualification_types);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function bank_account_types()
    {
        try {
            $bank_account_types = config('common.bank_account_types');
            return response()->json($bank_account_types);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function file_types()
    {
        try {
            $file_types = FileType::all();
            return response()->json($file_types);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function salary_types()
    {
        try {
            $salary_types = SalaryType::all();
            return response()->json($salary_types);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function relationships()
    {
        try {
            $relationships = Relationship::all();
            return response()->json($relationships);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function places()
    {
        try {
            $places = [
                ['id' => 1, 'name' => 'Office'],
                ['id' => 2, 'name' => 'Field'],
            ];
            return response()->json($places);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function holiday_types()
    {
        try {
            $holiday_types = HolidayType::all();
            return response()->json($holiday_types);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function locations()
    {
        try {
            $locations = Location::all();
            return response()->json($locations);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function interview_types()
    {
        try {
            $interview_types = InterviewType::all();
            return response()->json($interview_types);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function eventTypes()
    {
        try {
            $eventTypes = EventType::all();
            return response()->json($eventTypes);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function provinces()
    {
        try {
            $provinces = Province::all();
            return response()->json($provinces);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function districts()
    {
        try {
            $districts = District::whereHas('province')
                ->get();
            return response()->json($districts);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function cities()
    {
        try {
            $cities = City::whereHas('province')
                ->whereHas('district')
                ->get();
            return response()->json($cities);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function departments()
    {
        try {
            $departments = Department::all();
            return response()->json($departments);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}

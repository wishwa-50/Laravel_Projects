<?php

namespace Modules\Hr\app\Http\Requests;

use App\Rules\Base64Image;
use App\Rules\CommonRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('employee');
        if ($this->input('tab_name') == 'basic') {
            $rules = [
                'name' => ['required', 'string', 'max:255', Rule::unique('employees')->whereNull('deleted_at'), 'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', 'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/'],
                'name_with_initials' => ['required', 'string', 'max:255'],
                'first_name' => ['required', 'string', 'max:255', 'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', 'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/'],
                'last_name' => ['required', 'string', 'max:255', 'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', 'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/'],
                'emp_no' => ['required', 'max:20', Rule::unique('employees')->whereNull('deleted_at')],
                'department_id' => ['required'],
                'designation_id' => ['required'],
                'epf_no' => ['required', 'string', 'max:10', Rule::unique('employees')->whereNull('deleted_at')],
                'gender' => ['required'],
                'blood_group' => ['nullable', 'string', 'max:3'],
                'nic' => ['required', 'string', 'min:10', 'max:12', 'regex:/^\d{9}[ VvXx]?$|^\d{12}$/', Rule::unique('employees')->whereNull('deleted_at')],
                'contact_no' => ['required', 'string', 'regex:/^\+?\d{10}$/'],
                'additional_contact_no' => ['nullable', 'string', 'regex:/^\+?\d{10}$/'],
                'dob' => ['required', 'date'],
                'doj' => ['required', 'date'],
                'email' => ['required', 'email:rfc,dns', 'max:255', Rule::unique('employees')->whereNull('deleted_at')],
                'role_id' => ['required', 'not_in:0', 'exists:roles,id'],
                'supervisor_id' => ['nullable', 'not_in:0', 'exists:employees,id'],
                'branch_id' => ['required', 'not_in:0', 'exists:branches,id'],
                'category_id' => ['required', 'not_in:0', 'exists:categories,id'],
                'grade_id' => ['nullable', 'not_in:0', 'exists:grades,id'],
                'password' => ['required', 'string', 'min:8'],
                'password_confirmation' => ['required_with:password', 'same:password'],
                'shift_id' => ['required'],
                'image' => ['nullable', 'string'],
                'isUser' => ['nullable'],
            ];

            if ($this->isMethod('patch') || $this->isMethod('put')) {
                $rules['name'] = ['required', 'string', 'max:255', 'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/', 'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/', Rule::unique('employees')->whereNull('deleted_at')->ignore($id)];
                $rules['emp_no'] = ['required', 'max:20', Rule::unique('employees')->whereNull('deleted_at')->ignore($id)];
                $rules['epf_no'] = ['nullable', 'string', 'max:10', Rule::unique('employees')->whereNull('deleted_at')->ignore($id)];
                $rules['nic'] = ['required', 'string', 'min:10', 'max:12', 'regex:/^\d{9}[ VvXx]?$|^\d{12}$/', Rule::unique('employees')->whereNull('deleted_at')->ignore($id)];
                $rules['email'] = ['required', 'email:rfc,dns', 'max:255', Rule::unique('employees')->whereNull('deleted_at')->ignore($id)];
                $rules['password'] = ['nullable', 'string', 'min:8'];
                $rules['password_confirmation'] = ['nullable'];
                $rules['image'] = ['nullable', 'string'];
            }
        }

        if ($this->input('tab_name') == 'address') {
            $rules = [
                'permenent_address_1' => ['required', 'string', 'max:255'],
                'permenent_address_2' => ['required_with:permenent_address_1', 'string', 'max:255'],
                'permenent_address_3' => ['required_with:permenent_address_1', 'string', 'max:255'],
                'permenent_city_id' => ['nullable', 'not_in:0'],
                'permenent_country_id' => ['nullable', 'not_in:0'],
                'residential_address_1' => ['nullable', 'string', 'max:255'],
                'residential_address_2' => ['nullable', 'string', 'max:255'],
                'residential_address_3' => ['nullable', 'string', 'max:255'],
                'residential_city_id' => ['nullable', 'not_in:0'],
                'residential_country_id' => ['nullable', 'not_in:0'],
            ];
        }

        if ($this->input('tab_name') == 'education') {
            $rules = [
                'qualification_type' => ['required', 'string', 'max:255'],
                'institute_name' => ['nullable', 'string', 'max:255'],
                'course_name' => ['nullable', 'string', 'max:255'],
                'completed_year' => ['nullable', 'digits:4'],
            ];
        }
        return $rules;
    }

    public function messages(): array
    {
        $fields = array_keys($this->rules());
        return CommonRule::commonMessages($fields);
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

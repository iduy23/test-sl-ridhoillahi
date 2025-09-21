<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
    $id = $this->route('employee')?->id;
    return [
    'employee_code' => 'required|string|max:50|unique:employees,employee_code,' . $id,
    'name' => 'required|string|max:150',
    'gender' => 'nullable|in:M,F',
    'date_of_birth' => 'nullable|date',
    'email' => 'required|email|unique:employees,email,' . $id,
    'phone' => 'nullable|string|max:30',
    'department_id' => 'required|exists:departments,id',
    'position_id' => 'required|exists:positions,id',
    'hire_date' => 'nullable|date',
    'status' => 'required|in:active,inactive',
    'address' => 'nullable|string',
    ];
    }
}

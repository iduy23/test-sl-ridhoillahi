<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;


class EmployeeController extends Controller
{
public function index(Request $request)
{
$q = $request->get('q');
$employees = Employee::with(['department','position'])
->when($q, function($qr) use ($q){
$qr->where(function($w) use ($q){
$w->where('employee_code','like',"%$q%")
->orWhere('name','like',"%$q%")
->orWhere('email','like',"%$q%");
});
})
->latest()->paginate(10)->withQueryString();
return view('employees.index', compact('employees','q'));
}

public function apiIndex() {
    return EmployeeResource::collection(
        Employee::with(['department','position'])->latest()->paginate(10)
    );
}

public function create()
{
return view('employees.create', [
'departments' => Department::orderBy('name')->get(),
'positions' => Position::orderBy('name')->get(),
]);
}


public function store(EmployeeRequest $request)
{
Employee::create($request->validated());
return redirect()->route('employees.index')->with('success','Employee created');
}


public function edit(Employee $employee)
{
return view('employees.edit', [
'employee' => $employee,
'departments' => Department::orderBy('name')->get(),
'positions' => Position::orderBy('name')->get(),
]);
}


public function update(EmployeeRequest $request, Employee $employee)
{
$employee->update($request->validated());
return redirect()->route('employees.index')->with('success','Employee updated');
}


public function destroy(Employee $employee)
{
$employee->delete();
return back()->with('success','Employee deleted');
}
}

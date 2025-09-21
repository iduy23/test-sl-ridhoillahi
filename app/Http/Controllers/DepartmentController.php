<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


class DepartmentController extends Controller
{
public function index(Request $request): View
{
$q = $request->get('q');
$departments = Department::when($q, fn($qr) => $qr->where('name','like',"%$q%"))
->latest()->paginate(10)->withQueryString();
return view('departments.index', compact('departments','q'));
}


public function create(): View { return view('departments.create'); }


public function store(DepartmentRequest $request): RedirectResponse
{
Department::create($request->validated());
return redirect()->route('departments.index')->with('success','Department created');
}


public function edit(Department $department): View
{ return view('departments.edit', compact('department')); }


public function update(DepartmentRequest $request, Department $department): RedirectResponse
{
$department->update($request->validated());
return redirect()->route('departments.index')->with('success','Department updated');
}


public function destroy(Department $department): RedirectResponse
{
$department->delete();
return back()->with('success','Department deleted');
}
}

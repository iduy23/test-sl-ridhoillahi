<?php

namespace App\Http\Controllers;

use App\Http\Requests\PositionRequest;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $positions = Position::with('department')
            ->when($q, fn($qr)=>$qr->where(fn($w)=>$w
                ->where('name','like',"%{$q}%")
                ->orWhereHas('department', fn($d)=>$d->where('name','like',"%{$q}%"))
            ))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('positions.index', compact('positions','q'));
    }

    public function create()
    {
        return view('positions.create', [
            'departments' => Department::orderBy('name')->get()
        ]);
    }

    public function store(PositionRequest $request)
    {
        Position::create($request->validated());
        return redirect()->route('positions.index')->with('success','Position created');
    }

    public function edit(Position $position)
    {
        return view('positions.edit', [
            'position'    => $position,
            'departments' => Department::orderBy('name')->get()
        ]);
    }

    public function update(PositionRequest $request, Position $position)
    {
        $position->update($request->validated());
        return redirect()->route('positions.index')->with('success','Position updated');
    }

    public function destroy(Position $position)
    {
        $position->delete();
        return back()->with('success','Position deleted');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('positions/Index',[
            'positions' => Position::with('department')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return inertia('positions/Create',[
            'departments' => $departments
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required'],
            'base_salary' => ['nullable', 'numeric'],
        ]);

        Position::create($validated);

        return redirect()->route('positions.index'); // ✅ redirect here
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        $position->load([
            'department',
            'employees.user'
        ]);

        return inertia('positions/Show',[
            'position' => $position
        ]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

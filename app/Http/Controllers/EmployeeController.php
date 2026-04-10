<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with(['user','position.department','manager.user'])->get();
        return inertia('employees/Index',[
            'employees' => $employees
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('employees/Create', [
            'departments' => Department::select('id','name')->get(),
            'roles' => Role::select('name')->get(),
        ]);
    }

    public function getPositions($departmentId)
    {
        return Position::where('department_id', $departmentId)
            ->select('id', 'name', 'base_salary')
            ->get();
    }

    public function getManagers($departmentId)
    {
        return Employee::with('user:id,name')
            ->whereHas('position', function ($query) use ($departmentId) {
                $query->where('department_id', $departmentId);
            })
            ->get(['id', 'user_id']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','min:6'],
            'role' => ['required'],
            'position_id' => ['required','exists:positions,id'],
            'manager_id' => ['nullable','exists:employees,id'],
            'salary' => ['nullable','numeric'],
            'hire_date' => ['nullable','date'],
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole($validated['role']);

            Employee::create([
                'user_id' => $user->id,
                'position_id' => $validated['position_id'],
                'manager_id' => $validated['manager_id'] ?? null,
                'employee_number' => 'EN' . rand(100000, 999999),
                'salary' => $validated['salary'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
            ]);
        });

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load([
            'user',
            'position.department',
            'manager.user',
            'subordinates.user'
        ]);

        return Inertia::render('employees/Show', [
            'employee' => $employee,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::with(['user', 'position.department', 'manager.user'])->findOrFail($id);

        // Load all roles and departments for select options
        $roles = Role::all();
        $departments = Department::all();

        // Load positions and managers based on employee's department
        $positions = $employee->position
            ? Position::where('department_id', $employee->position->department_id)->get()
            : collect();

        $managers = $employee->position
            ? Employee::with('user')
                ->whereHas('position', fn($q) => $q->where('department_id', $employee->position->department_id))
                ->where('id', '!=', $employee->id) // can't be their own manager
                ->get()
            : collect();

        return Inertia::render('employees/Edit', [
            'employee' => $employee,
            'roles' => $roles,
            'departments' => $departments,
            'positions' => $positions,
            'managers' => $managers,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'role' => 'required',
            'position_id' => 'required',
        ]);

        DB::transaction(function () use ($request, $employee) {
            // Update user
            $employee->user()->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Sync role
            $employee->user->syncRoles($request->role);

            // Update employee
            $employee->update([
                'position_id' => $request->position_id,
                'manager_id' => $request->manager_id,
                'salary' => $request->salary,
                'hire_date' => $request->hire_date,
            ]);
        });

        return redirect()->route('employees.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

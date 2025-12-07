<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Office;
use App\Models\Position;
use App\Models\ActivityLog; 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $employees = $query->with(['position.division', 'office'])
                           ->latest()
                           ->paginate(5);

        return view('admin.employees.index', compact('employees'));
    }

    public function show(User $employee)
    {
        $employee->load(['position.division', 'office']);

        return view('admin.employees.show', compact('employee'));
    }

    public function create()
    {
        $positions = Position::all();
        $offices = Office::all();

        return view('admin.employees.create', compact('positions', 'offices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8',
            'role'      => 'required|in:admin,user',

            'nik'         => 'unique:users,nik',
            'position_id' => 'required|exists:positions,id',
            'office_id'   => 'required|exists:offices,id',
            'join_date'   => 'required|date',
            'status_ptkp' => 'required|string',

            'phone'       => 'required|string',
            'address'     => 'nullable|string',
            'birth_place' => 'nullable|string',
            'birth_date'  => 'nullable|date',

            'bank_name'           => 'nullable|string',
            'bank_account_number' => 'nullable|string',
            'bank_account_holder' => 'nullable|string',
            'has_npwp'            => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = true;

        $user = User::create($validated);

        // 2. LOGGING
        ActivityLog::record('Create Employee', 'Created new employee: ' . $user->name);

        return redirect()->route('admin.employees.index')->with('success', 'Employee added successfully!');
    }

    public function edit(User $employee)
    {
        $positions = Position::all();
        $offices = Office::all();
        return view('admin.employees.edit', compact('employee', 'positions', 'offices'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => ['required', 'email', Rule::unique('users')->ignore($employee->id)],
            'nik'       => ['required', Rule::unique('users')->ignore($employee->id)],
            'position_id' => 'required|exists:positions,id',
            'phone'     => 'required|string',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $validated['has_npwp'] = $request->has('has_npwp');
        $validated['is_active'] = $request->has('is_active');

        $employee->update($validated);

        // 3. LOGGING
        ActivityLog::record('Update Employee', 'Updated employee data: ' . $employee->name);

        return redirect()->route('admin.employees.index')->with('success', 'Employee data has been updated!');
    }

    public function destroy(User $employee)
    {
        // Capture name before deleting
        $name = $employee->name;

        $employee->delete();

        // 4. LOGGING
        ActivityLog::record('Delete Employee', 'Deleted employee: ' . $name);

        return back()->with('success', 'Employee data has been deleted.');
    }
}

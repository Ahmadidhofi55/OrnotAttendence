<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    /**
     * Display a listing of allowance types.
     */
    public function index(Request $request)
    {
        $query = Allowance::withCount('users');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $allowances = $query->paginate(5);

        return view('admin.allowances.index', compact('allowances'));
    }

    /**
     * Show form to create new type.
     */
    public function create()
    {
        return view('admin.allowances.create');
    }

    /**
     * Store new type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:allowance,deduction',
        ]);

        $allowance = Allowance::create($validated);

        // LOGGING
        ActivityLog::record('Create', 'Created new allowance type: ' . $allowance->name);

        return redirect()->route('admin.allowances.index')
            ->with('success', 'Allowance type created successfully!');
    }

    /**
     * Display the specified allowance and assigned employees.
     */
    public function show(Allowance $allowance)
    {
        $allowance->load('users');

        $users = User::where('role', 'user')
            ->whereDoesntHave('allowances', function ($q) use ($allowance) {
                $q->where('allowance_id', $allowance->id);
            })->get();

        return view('admin.allowances.show', compact('allowance', 'users'));
    }

    /**
     * Assign allowance to an employee.
     */
    public function assignEmployee(Request $request, Allowance $allowance)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount'  => 'required|numeric|min:0',
        ]);

        // Attach
        $allowance->users()->attach($request->user_id, ['amount' => $request->amount]);

        // Fetch User Name for Logging
        $user = User::find($request->user_id);

        // LOGGING
        ActivityLog::record('Assign Allowance', "Assigned {$allowance->name} to employee {$user->name} with amount {$request->amount}");

        return back()->with('success', 'Allowance assigned to employee successfully.');
    }

    /**
     * Remove allowance from an employee.
     */
    public function removeEmployee(Allowance $allowance, $userId)
    {
        $allowance->users()->detach($userId);

        // Fetch User Name for Logging
        $user = User::find($userId);

        // LOGGING
        ActivityLog::record('Remove Allowance', "Removed {$allowance->name} from employee {$user->name}");

        return back()->with('success', 'Employee removed from this allowance.');
    }

    /**
     * Show form to edit.
     */
    public function edit(Allowance $allowance)
    {
        return view('admin.allowances.edit', compact('allowance'));
    }

    /**
     * Update type.
     */
    public function update(Request $request, Allowance $allowance)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:allowance,deduction',
        ]);

        // Save old name for log context if needed, but current name is fine
        $allowance->update($validated);

        // LOGGING
        ActivityLog::record('Update', 'Updated allowance type: ' . $allowance->name);

        return redirect()->route('admin.allowances.index')
            ->with('success', 'Allowance type updated successfully!');
    }

    /**
     * Delete type.
     */
    public function destroy(Allowance $allowance)
    {
        if ($allowance->users()->count() > 0) {
            return back()->with('error', 'Cannot delete! This allowance is currently assigned to employees.');
        }

        $name = $allowance->name; // Capture name before delete
        $allowance->delete();

        // LOGGING
        ActivityLog::record('Delete', 'Deleted allowance type: ' . $name);

        return back()->with('success', 'Allowance type deleted successfully.');
    }
}

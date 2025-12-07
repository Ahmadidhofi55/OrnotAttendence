<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    /**
     * Display a listing of the divisions.
     */
    public function index(Request $request)
    {
        $query = Division::withCount('positions');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $divisions = $query->paginate(5);

        return view('admin.divisions.index', compact('divisions'));
    }

    /**
     * Show the form for creating a new division.
     */
    public function create()
    {
        return view('admin.divisions.create');
    }

    /**
     * Store a newly created division in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:divisions,name',
            'description' => 'nullable|string|max:500',
        ]);

        $division = Division::create($validated);

        // 2. LOGGING
        ActivityLog::record('Create Division', 'Created new division: ' . $division->name);

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Division created successfully!');
    }

    /**
     * Display the specified division.
     */
    public function show(Division $division)
    {
        $division->load(['positions.users']);
        return view('admin.divisions.show', compact('division'));
    }

    /**
     * Show the form for editing the specified division.
     */
    public function edit(Division $division)
    {
        return view('admin.divisions.edit', compact('division'));
    }

    /**
     * Update the specified division in storage.
     */
    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:divisions,name,' . $division->id,
            'description' => 'nullable|string|max:500',
        ]);

        $division->update($validated);

        // 3. LOGGING
        ActivityLog::record('Update Division', 'Updated division: ' . $division->name);

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Division updated successfully!');
    }

    /**
     * Remove the specified division from storage.
     */
    public function destroy(Division $division)
    {
        if ($division->positions()->count() > 0) {
            return back()->with('error', 'Delete failed! This division still contains active Positions. Please remove them first.');
        }

        // Capture name before deletion for the log
        $name = $division->name;

        $division->delete();

        // 4. LOGGING
        ActivityLog::record('Delete Division', 'Deleted division: ' . $name);

        return back()->with('success', 'Division deleted successfully.');
    }
}

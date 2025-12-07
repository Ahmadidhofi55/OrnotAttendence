<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Position;
use App\Models\ActivityLog; 
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $query = Position::with('division');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('division', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        $positions = $query->paginate(5);

        return view('admin.positions.index', compact('positions'));
    }

    public function show(Position $position)
    {
        $position->load(['division', 'users']);
        return view('admin.positions.show', compact('position'));
    }

    public function create()
    {
        $divisions = Division::all();
        return view('admin.positions.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'basic_salary' => 'required|numeric|min:0',
            'position_allowance' => 'required|numeric|min:0',
            'daily_meal_allowance' => 'required|numeric|min:0',
            'daily_transportation_allowance' => 'required|numeric|min:0',
        ]);

        $position = Position::create($validated);

        ActivityLog::record(
            'Create Position',
            "Created new position: {$position->name} in Division ID {$position->division_id}"
        );

        return redirect()->route('admin.positions.index')
                         ->with('success', 'Position successfully added!');
    }

    /**
     * Form edit jabatan.
     */
    public function edit(Position $position)
    {
        $divisions = Division::all();
        return view('admin.positions.edit', compact('position', 'divisions'));
    }

    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'basic_salary' => 'required|numeric|min:0',
            'position_allowance' => 'required|numeric|min:0',
            'daily_meal_allowance' => 'required|numeric|min:0',
            'daily_transportation_allowance' => 'required|numeric|min:0',
        ]);

        $oldName = $position->name;

        $position->update($validated);

        ActivityLog::record(
            'Update Position',
            "Updated position details from '{$oldName}' to '{$position->name}'"
        );

        return redirect()->route('admin.positions.index')
                         ->with('success', 'Position data has been updated!');
    }

    public function destroy(Position $position)
    {
        if ($position->users()->count() > 0) {
            return back()->with('error', 'Failed to delete! There are still employees with this position.');
        }
        $name = $position->name;

        $position->delete();

        ActivityLog::record(
            'Delete Position',
            "Deleted position: {$name}"
        );

        return back()->with('success', 'The position has been successfully deleted.');
    }
}

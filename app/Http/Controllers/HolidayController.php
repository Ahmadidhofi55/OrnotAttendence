<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\ActivityLog; 
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    /**
     * Display a listing of holidays.
     */
    public function index(Request $request)
    {
        $query = Holiday::orderBy('holiday_date', 'desc');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $holidays = $query->paginate(5);

        return view('admin.holidays.index', compact('holidays'));
    }

    /**
     * Display the specified holiday.
     */
    public function show(Holiday $holiday)
    {
        return view('admin.holidays.show', compact('holiday'));
    }

    /**
     * Show the form for creating a new holiday.
     */
    public function create()
    {
        return view('admin.holidays.create');
    }

    /**
     * Store a newly created holiday in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date',
            'description'  => 'nullable|string|max:500',
        ]);

        $holiday = Holiday::create($validated);

        // 2. LOGGING
        ActivityLog::record('Create Holiday', 'Created new holiday: ' . $holiday->title . ' on ' . $holiday->holiday_date->format('Y-m-d'));

        return redirect()->route('admin.holidays.index')
            ->with('success', 'Holiday created successfully!');
    }

    /**
     * Show the form for editing the specified holiday.
     */
    public function edit(Holiday $holiday)
    {
        return view('admin.holidays.edit', compact('holiday'));
    }

    /**
     * Update the specified holiday in storage.
     */
    public function update(Request $request, Holiday $holiday)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date,' . $holiday->id,
            'description'  => 'nullable|string|max:500',
        ]);

        $holiday->update($validated);

        // 3. LOGGING
        ActivityLog::record('Update Holiday', 'Updated holiday: ' . $holiday->title);

        return redirect()->route('admin.holidays.index')
            ->with('success', 'Holiday updated successfully!');
    }

    /**
     * Remove the specified holiday from storage.
     */
    public function destroy(Holiday $holiday)
    {
        // Capture data before delete for the log
        $title = $holiday->title;
        $date = $holiday->holiday_date->format('Y-m-d');

        $holiday->delete();

        // 4. LOGGING
        ActivityLog::record('Delete Holiday', "Deleted holiday: {$title} ({$date})");

        return back()->with('success', 'Holiday deleted successfully.');
    }
}

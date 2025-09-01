<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('stage')->get();
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        $stages = Stage::all();
        return view('activities.create', compact('stages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity_name' => 'required|string|max:50',
            'stage_id' => 'required|string|exists:stages,stage_id',
            'is_active' => 'nullable|in:Active,Inactive',
        ]);

        $activity = Activity::create([
            'activity_name' => $request->activity_name,
            'stage_id' => $request->stage_id,
            'is_active' => $request->is_active ?? 'Active',
        ]);

        return redirect()->route('activities.index')->with('success', 'Activity created successfully with ID: ' . $activity->activity_id);
    }

    public function show(Activity $activity)
    {
        $activity->load('stage');
        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        $stages = Stage::all();
        $activity->load('stage');
        return view('activities.edit', compact('activity', 'stages'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'activity_name' => 'required|string|max:50',
            'stage_id' => 'required|string|exists:stages,stage_id',
            'is_active' => 'nullable|in:Active,Inactive',
        ]);

        $activity->update([
            'activity_name' => $request->activity_name,
            'stage_id' => $request->stage_id,
            'is_active' => $request->is_active ?? $activity->is_active,
        ]);

        return redirect()->route('activities.index')->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('activities.index')->with('success', 'Activity deleted successfully.');
    }
}
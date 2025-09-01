<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StageController extends Controller
{
    public function index()
    {
        $stages = Stage::withCount('activities')->get();
        return view('stages.index', compact('stages'));
    }

    public function create()
    {
        return view('stages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'stage_name' => 'required|string|max:50|unique:stages',
        ]);

        $stage = Stage::create([
            'stage_name' => $request->stage_name,
        ]);

        return redirect()->route('stages.index')->with('success', 'Stage created successfully with ID: ' . $stage->stage_id);
    }

    public function show(Stage $stage)
    {
        $stage->loadCount('activities');
        $stage->load(['activities' => function ($query) {
            $query->latest();
        }]);
        return view('stages.show', compact('stage'));
    }

    public function edit(Stage $stage)
    {
        return view('stages.edit', compact('stage'));
    }

    public function update(Request $request, Stage $stage)
    {
        $request->validate([
            'stage_name' => ['required', 'string', 'max:50', Rule::unique('stages')->ignore($stage->id)],
        ]);

        $stage->update([
            'stage_name' => $request->stage_name,
        ]);

        return redirect()->route('stages.index')->with('success', 'Stage updated successfully.');
    }

    public function destroy(Stage $stage)
    {
        // Check if stage has activities
        if ($stage->activities()->exists()) {
            return redirect()->route('stages.index')->with('error', 'Cannot delete stage that has activities. Please delete all activities first.');
        }

        $stage->delete();
        return redirect()->route('stages.index')->with('success', 'Stage deleted successfully.');
    }
}
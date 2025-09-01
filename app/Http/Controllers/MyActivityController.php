<?php

namespace App\Http\Controllers;

use App\Models\MyActivity;
use App\Models\Activity;
use App\Models\Stage;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class MyActivityController extends Controller
{
    /**
     * Display the kanban board for my activities.
     */
    public function index()
    {
        $stages = Stage::with(['activities' => function($query) {
            $query->with(['myActivities' => function($subQuery) {
                $subQuery->with('project')
                    ->forCurrentUser()
                    ->orderBy('created_at', 'desc');
            }]);
        }])->orderBy('stage_name')->get();

        // Get user's projects for the create form
        $userProjects = Project::where('assign_to', Auth::user()->name)->get();

        return view('my-activities.index', compact('stages', 'userProjects'));
    }

    /**
     * Store a newly created activity update.
     */
    public function store(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,activity_id',
            'project_id' => 'required|exists:projects,project_id',
            'description' => 'required|string|max:1000',
            'activity_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Check if project is assigned to current user
        $project = Project::where('project_id', $request->project_id)
            ->where('assign_to', Auth::user()->name)
            ->first();

        if (!$project) {
            return back()->withErrors(['project_id' => 'You can only add activities to your assigned projects.']);
        }

        $data = $request->only(['activity_id', 'project_id', 'description']);

        // Handle image upload
        if ($request->hasFile('activity_image')) {
            $image = $request->file('activity_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('public/activities', $imageName);
            $data['activity_image'] = $imageName;
        }

        MyActivity::create($data);

        return back()->with('success', 'Activity update added successfully!');
    }

    /**
     * Update the specified activity.
     */
    public function update(Request $request, MyActivity $myActivity)
    {
        // Check if the activity belongs to current user's project
        if ($myActivity->project->assign_to !== Auth::user()->name) {
            return back()->withErrors(['error' => 'You can only edit your own activities.']);
        }

        $request->validate([
            'description' => 'required|string|max:1000',
            'activity_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = ['description' => $request->description];

        // Handle image upload
        if ($request->hasFile('activity_image')) {
            // Delete old image if exists
            if ($myActivity->activity_image) {
                Storage::delete('public/activities/' . $myActivity->activity_image);
            }

            $image = $request->file('activity_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('public/activities', $imageName);
            $data['activity_image'] = $imageName;
        }

        $myActivity->update($data);

        return back()->with('success', 'Activity update updated successfully!');
    }

    /**
     * Remove the specified activity.
     */
    public function destroy(MyActivity $myActivity)
    {
        // Check if the activity belongs to current user's project
        if ($myActivity->project->assign_to !== Auth::user()->name) {
            return back()->withErrors(['error' => 'You can only delete your own activities.']);
        }

        // Delete image if exists
        if ($myActivity->activity_image) {
            Storage::delete('public/activities/' . $myActivity->activity_image);
        }

        $myActivity->delete();

        return back()->with('success', 'Activity update deleted successfully!');
    }

    /**
     * Move activity to different stage via AJAX
     */
    public function moveToStage(Request $request, MyActivity $myActivity)
    {
        $request->validate([
            'stage_id' => 'required|exists:stages,stage_id',
        ]);

        // Check if the activity belongs to current user's project
        if ($myActivity->project->assign_to !== Auth::user()->name) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Find activity in the target stage
        $targetActivity = Activity::where('stage_id', $request->stage_id)->first();
        
        if (!$targetActivity) {
            return response()->json(['error' => 'No activity found in target stage'], 400);
        }

        $myActivity->update(['activity_id' => $targetActivity->activity_id]);

        return response()->json([
            'success' => true,
            'message' => 'Activity moved successfully!'
        ]);
    }

    /**
     * Get activities by stage for AJAX requests
     */
    public function getActivitiesByStage($stageId)
    {
        $activities = Activity::where('stage_id', $stageId)->get();
        return response()->json($activities);
    }
}

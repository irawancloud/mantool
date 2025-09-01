<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index()
    {
        $projects = Project::with(['quotation', 'assignedUser'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $quotations = Quotation::all();
        $users = User::all();
        $projectId = Project::generateProjectId();

        return view('projects.create', compact('quotations', 'users', 'projectId'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|string|max:20|unique:projects',
            'quotation_id' => 'required|string|max:20',
            'description' => 'required|string',
            'assign_to' => 'required|string',
            'timeline' => 'required|integer|min:1',
            'date_from' => 'required|date',
            'date_end' => 'required|date|after_or_equal:date_from',
        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        $project->load(['quotation', 'assignedUser']);
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        $quotations = Quotation::all();
        $users = User::all();

        return view('projects.edit', compact('project', 'quotations', 'users'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_id' => 'required|string|max:20|unique:projects,project_id,' . $project->project_id . ',project_id',
            'quotation_id' => 'required|string|max:20',
            'description' => 'required|string',
            'assign_to' => 'required|string',
            'timeline' => 'required|integer|min:1',
            'date_from' => 'required|date',
            'date_end' => 'required|date|after_or_equal:date_from',
        ]);

        $project->update($request->all());

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
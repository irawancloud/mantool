<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\MyActivity;
use App\Models\Note;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get summary counts
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('is_active', 'Active')->count();
        
        $totalProjects = Project::count();
        
        // Get all projects to calculate status-based counts
        $allProjects = Project::all();
        $completedProjects = $allProjects->filter(function($project) {
            return $project->status === 'completed';
        })->count();
        
        $activeProjects = $allProjects->filter(function($project) {
            return !in_array($project->status, ['completed', 'archived']);
        })->count();
        
        $totalQuotations = Quotation::count();
        // Since quotations table doesn't have status column, we'll use total count
        $approvedQuotations = $totalQuotations; // For now, assume all are approved
        
        $totalActivities = MyActivity::count();
        $todayActivities = MyActivity::whereDate('created_at', Carbon::today())->count();
        
        $totalNotes = Note::count();
        
        // Get recent projects (last 5)
        $recentProjects = Project::with(['quotation'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Get recent activities (last 5)
        $recentActivities = MyActivity::with(['project', 'activity.stage'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Get project status distribution from all projects
        $projectsByStatus = $allProjects->groupBy(function($project) {
            return $project->status;
        })->map(function($group) {
            return $group->count();
        });
            
        // Calculate completion percentage
        $completionRate = $totalProjects > 0 ? round(($completedProjects / $totalProjects) * 100, 1) : 0;
        
        // Get this month's statistics
        $thisMonthProjects = Project::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
            
        $thisMonthQuotations = Quotation::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        return view('dashboard.index', compact(
            'totalCustomers',
            'activeCustomers', 
            'totalProjects',
            'activeProjects',
            'completedProjects',
            'totalQuotations',
            'approvedQuotations',
            'totalActivities',
            'todayActivities',
            'totalNotes',
            'recentProjects',
            'recentActivities',
            'projectsByStatus',
            'completionRate',
            'thisMonthProjects',
            'thisMonthQuotations'
        ));
    }
}
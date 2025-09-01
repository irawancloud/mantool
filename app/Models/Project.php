<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'quotation_id',
        'description',
        'assign_to',
        'timeline',
        'date_from',
        'date_end',
    ];

    protected $casts = [
        'date_from' => 'date',
        'date_end' => 'date',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'project_id';
    }

    /**
     * Get the quotation that owns the project.
     */
    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id', 'quotation_id');
    }

    /**
     * Get the user assigned to the project.
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assign_to', 'name');
    }

    /**
     * Get all activities for this project.
     */
    public function myActivities()
    {
        return $this->hasMany(MyActivity::class, 'project_id', 'project_id');
    }

    /**
     * Calculate project progress based on activity stages
     */
    public function getProgressAttribute()
    {
        // Get the latest activity for this project
        $latestActivity = MyActivity::where('project_id', $this->project_id)
            ->with(['activity.stage'])
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestActivity && $latestActivity->activity && $latestActivity->activity->stage) {
            $stageName = strtolower($latestActivity->activity->stage->stage_name);
            return $this->mapStageToProgress($stageName);
        }

        // Fallback to date-based progress if no activities
        return $this->getDateBasedProgress();
    }

    /**
     * Get date-based progress (fallback)
     */
    public function getDateBasedProgress()
    {
        $now = Carbon::now();
        $start = Carbon::parse($this->date_from);
        $end = Carbon::parse($this->date_end);

        if ($now < $start) {
            return 0; // Not started
        }

        if ($now > $end) {
            return 100; // Completed or overdue
        }

        $totalDays = $start->diffInDays($end);
        $elapsedDays = $start->diffInDays($now);

        return $totalDays > 0 ? round(($elapsedDays / $totalDays) * 100) : 0;
    }

    /**
     * Map stage name to progress percentage
     */
    private function mapStageToProgress($stageName)
    {
        $progressMap = [
            // Planning stages (0-20%)
            'todo' => 5,
            'to do' => 5,
            'backlog' => 5,
            'planning' => 15,
            
            // Development stages (20-80%)
            'in progress' => 40,
            'in-progress' => 40,
            'ongoing' => 40,
            'development' => 50,
            'working' => 50,
            'coding' => 60,
            'testing' => 75,
            'review' => 80,
            'qa' => 85,
            
            // Completion stages (90-100%)
            'done' => 100,
            'completed' => 100,
            'finished' => 100,
            'deployed' => 100,
            'closed' => 100,
            'archived' => 100,
        ];

        return $progressMap[$stageName] ?? 25; // Default 25% for unknown stages
    }

    /**
     * Get project status based on latest activity stage
     */
    public function getStatusAttribute()
    {
        // Get the latest activity for this project
        $latestActivity = MyActivity::where('project_id', $this->project_id)
            ->with(['activity.stage'])
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestActivity && $latestActivity->activity && $latestActivity->activity->stage) {
            $stageName = strtolower($latestActivity->activity->stage->stage_name);
            
            // Map stage names to project status
            return $this->mapStageToStatus($stageName);
        }

        // Fallback to date-based status if no activities
        return $this->getDateBasedStatus();
    }

    /**
     * Get date-based status (fallback)
     */
    public function getDateBasedStatus()
    {
        $now = Carbon::now();
        $start = Carbon::parse($this->date_from);
        $end = Carbon::parse($this->date_end);

        if ($now < $start) {
            return 'pending';
        }

        if ($now > $end) {
            return 'overdue';
        }

        return 'in_progress';
    }

    /**
     * Map stage name to project status
     */
    private function mapStageToStatus($stageName)
    {
        $statusMap = [
            'todo' => 'pending',
            'to do' => 'pending',
            'backlog' => 'pending',
            'planning' => 'pending',
            'in progress' => 'in_progress',
            'in-progress' => 'in_progress',
            'ongoing' => 'in_progress',
            'development' => 'in_progress',
            'working' => 'in_progress',
            'testing' => 'in_progress',
            'review' => 'in_progress',
            'done' => 'completed',
            'completed' => 'completed',
            'finished' => 'completed',
            'deployed' => 'completed',
            'closed' => 'completed',
            'archived' => 'completed',
        ];

        return $statusMap[$stageName] ?? 'in_progress';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'in_progress' => 'primary',
            'completed' => 'success',
            'overdue' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Generate unique project ID
     */
    public static function generateProjectId()
    {
        $year = date('Y');
        $month = date('m');
        $lastProject = self::where('project_id', 'like', "PRJ{$year}{$month}%")
            ->orderBy('project_id', 'desc')
            ->first();

        if (!$lastProject) {
            $sequence = 1;
        } else {
            $lastSequence = (int) substr($lastProject->project_id, -4);
            $sequence = $lastSequence + 1;
        }

        return "PRJ{$year}{$month}" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}

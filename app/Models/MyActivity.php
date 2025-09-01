<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MyActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'my_activity_id',
        'activity_id',
        'project_id',
        'description',
        'activity_image',
    ];

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($myActivity) {
            if (empty($myActivity->my_activity_id)) {
                $myActivity->my_activity_id = self::generateMyActivityId();
            }
        });
    }

    /**
     * Generate unique my_activity_id
     */
    public static function generateMyActivityId()
    {
        $year = date('Y');
        $month = date('m');
        $date = date('d');
        
        $lastActivity = self::where('my_activity_id', 'like', "MYA{$year}{$month}{$date}%")
            ->orderBy('my_activity_id', 'desc')
            ->first();

        if (!$lastActivity) {
            $sequence = 1;
        } else {
            $lastSequence = (int) substr($lastActivity->my_activity_id, -4);
            $sequence = $lastSequence + 1;
        }

        return "MYA{$year}{$month}{$date}" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the project that owns the my activity.
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    /**
     * Get the activity that owns the my activity.
     */
    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id', 'activity_id');
    }

    /**
     * Get the stage through activity relationship
     */
    public function stage()
    {
        return $this->hasOneThrough(
            Stage::class,
            Activity::class,
            'activity_id', // Foreign key on Activity table
            'stage_id',    // Foreign key on Stage table
            'activity_id', // Local key on MyActivity table
            'stage_id'     // Local key on Activity table
        );
    }

    /**
     * Scope to get activities assigned to current user
     */
    public function scopeForCurrentUser($query)
    {
        return $query->whereHas('project', function($q) {
            $q->where('assign_to', Auth::user()->name);
        });
    }

    /**
     * Scope to get activities by stage
     */
    public function scopeByStage($query, $stageId)
    {
        return $query->whereHas('activity', function($q) use ($stageId) {
            $q->where('stage_id', $stageId);
        });
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    /**
     * Get activity image path
     */
    public function getImagePathAttribute()
    {
        if ($this->activity_image) {
            return asset('storage/activities/' . $this->activity_image);
        }
        return null;
    }
}

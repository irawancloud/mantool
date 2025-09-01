<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Activity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'activity_id',
        'activity_name',
        'stage_id',
        'is_active',
    ];

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($activity) {
            if (empty($activity->activity_id)) {
                $activity->activity_id = self::generateActivityId();
            }
        });
    }

    /**
     * Generate unique activity_id with format ACT + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateActivityId(): string
    {
        do {
            // Get the latest activity to determine running number
            $latestActivity = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestActivity ? ($latestActivity->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: ACT + running number (padded to 4 digits) + 3 digit random
            $activityId = sprintf('ACT%04d%s', $runningNumber, $randomString);
            
        } while (self::where('activity_id', $activityId)->exists());
        
        return $activityId;
    }

    /**
     * Find activity by activity_id
     *
     * @param string $activityId
     * @return Activity|null
     */
    public static function findByActivityId(string $activityId): ?Activity
    {
        return self::where('activity_id', $activityId)->first();
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'activity_id';
    }

    /**
     * Get the stage that owns the activity.
     */
    public function stage()
    {
        return $this->belongsTo(Stage::class, 'stage_id', 'stage_id');
    }

    /**
     * Get active activities only
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 'Active');
    }

    /**
     * Get inactive activities only
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', 'Inactive');
    }

    /**
     * Get the my activities for this activity.
     */
    public function myActivities()
    {
        return $this->hasMany(MyActivity::class, 'activity_id', 'activity_id');
    }
}

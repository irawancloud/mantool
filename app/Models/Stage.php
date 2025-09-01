<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'stage_id',
        'stage_name',
    ];

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($stage) {
            if (empty($stage->stage_id)) {
                $stage->stage_id = self::generateStageId();
            }
        });
    }

    /**
     * Generate unique stage_id with format STG + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateStageId(): string
    {
        do {
            // Get the latest stage to determine running number
            $latestStage = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestStage ? ($latestStage->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: STG + running number (padded to 4 digits) + 3 digit random
            $stageId = sprintf('STG%04d%s', $runningNumber, $randomString);
            
        } while (self::where('stage_id', $stageId)->exists());
        
        return $stageId;
    }

    /**
     * Find stage by stage_id
     *
     * @param string $stageId
     * @return Stage|null
     */
    public static function findByStageId(string $stageId): ?Stage
    {
        return self::where('stage_id', $stageId)->first();
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'stage_id';
    }

    /**
     * Get activities that belong to this stage.
     */
    public function activities()
    {
        return $this->hasMany(Activity::class, 'stage_id', 'stage_id');
    }
}

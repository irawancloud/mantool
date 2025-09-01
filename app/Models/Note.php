<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'note_id',
        'category_id',
        'note_content',
        'user_id',
    ];

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($note) {
            if (empty($note->note_id)) {
                $note->note_id = self::generateNoteId();
            }
        });
    }

    /**
     * Generate unique note_id with format NOTE + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateNoteId(): string
    {
        do {
            // Get the latest note to determine running number
            $latestNote = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestNote ? ($latestNote->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: NOTE + running number (padded to 4 digits) + 3 digit random
            $noteId = sprintf('NOTE%04d%s', $runningNumber, $randomString);
            
        } while (self::where('note_id', $noteId)->exists());
        
        return $noteId;
    }

    /**
     * Find note by note_id
     *
     * @param string $noteId
     * @return Note|null
     */
    public static function findByNoteId(string $noteId): ?Note
    {
        return self::where('note_id', $noteId)->first();
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'note_id';
    }

    /**
     * Get the category that owns the note.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /**
     * Get the user that owns the note.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}

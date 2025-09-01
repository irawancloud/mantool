<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'username',
        'password',
        'user_input',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            if (empty($user->user_id)) {
                $user->user_id = self::generateUserId();
            }
            
            // Auto generate username from email if not provided
            if (empty($user->username)) {
                $user->username = explode('@', $user->email)[0];
                
                // Ensure username is unique
                $originalUsername = $user->username;
                $counter = 1;
                while (self::where('username', $user->username)->exists()) {
                    $user->username = $originalUsername . $counter;
                    $counter++;
                }
            }
            
            // Set default user_input if not provided
            if (empty($user->user_input)) {
                $user->user_input = 'system';
            }
        });
    }

    /**
     * Generate unique user_id with format MT + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateUserId(): string
    {
        do {
            // Get the latest user to determine running number
            $latestUser = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestUser ? ($latestUser->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: MT + running number (padded to 4 digits) + 3 digit random
            $userId = sprintf('MT%04d%s', $runningNumber, $randomString);
            
        } while (self::where('user_id', $userId)->exists());
        
        return $userId;
    }

    /**
     * Get user by user_id
     *
     * @param string $userId
     * @return User|null
     */
    public static function findByUserId(string $userId): ?User
    {
        return self::where('user_id', $userId)->first();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'category_name',
        'subcategory_id',
        'subcategory_name',
    ];

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($category) {
            if (empty($category->category_id)) {
                $category->category_id = self::generateCategoryId();
            }
            if (empty($category->subcategory_id)) {
                $category->subcategory_id = self::generateSubcategoryId();
            }
        });
    }

    /**
     * Generate unique category_id with format CAT + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateCategoryId(): string
    {
        do {
            // Get the latest category to determine running number
            $latestCategory = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestCategory ? ($latestCategory->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: CAT + running number (padded to 4 digits) + 3 digit random
            $categoryId = sprintf('CAT%04d%s', $runningNumber, $randomString);
            
        } while (self::where('category_id', $categoryId)->exists());
        
        return $categoryId;
    }

    /**
     * Generate unique subcategory_id with format SUB + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateSubcategoryId(): string
    {
        do {
            // Get the latest category to determine running number
            $latestCategory = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestCategory ? ($latestCategory->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: SUB + running number (padded to 4 digits) + 3 digit random
            $subcategoryId = sprintf('SUB%04d%s', $runningNumber, $randomString);
            
        } while (self::where('subcategory_id', $subcategoryId)->exists());
        
        return $subcategoryId;
    }

    /**
     * Find category by category_id
     *
     * @param string $categoryId
     * @return Category|null
     */
    public static function findByCategoryId(string $categoryId): ?Category
    {
        return self::where('category_id', $categoryId)->first();
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'category_id';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'customer_name',
        'customer_address',
        'customer_phone',
        'customer_email',
        'customer_contact',
        'is_active',
    ];

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($customer) {
            if (empty($customer->customer_id)) {
                $customer->customer_id = self::generateCustomerId();
            }
        });
    }

    /**
     * Generate unique customer_id with format CUST + running number + 3 digit random string
     *
     * @return string
     */
    public static function generateCustomerId(): string
    {
        do {
            // Get the latest customer to determine running number
            $latestCustomer = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestCustomer ? ($latestCustomer->id + 1) : 1;
            
            // Generate 3 digit random string (alphanumeric)
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            // Format: CUST + running number (padded to 4 digits) + 3 digit random
            $customerId = sprintf('CUST%04d%s', $runningNumber, $randomString);
            
        } while (self::where('customer_id', $customerId)->exists());
        
        return $customerId;
    }

    /**
     * Find customer by customer_id
     *
     * @param string $customerId
     * @return Customer|null
     */
    public static function findByCustomerId(string $customerId): ?Customer
    {
        return self::where('customer_id', $customerId)->first();
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'customer_id';
    }

    /**
     * Get active customers only
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 'Active');
    }

    /**
     * Get inactive customers only
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', 'Inactive');
    }
}

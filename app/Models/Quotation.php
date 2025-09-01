<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_id',
        'quotation_date',
        'project_category',
        'project_name',
        'customer_id',
        'down_payment',
        'amount'
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'down_payment' => 'integer',
        'amount' => 'integer',
    ];

    public function getRouteKeyName()
    {
        return 'quotation_id';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quotation) {
            if (empty($quotation->quotation_id)) {
                $quotation->quotation_id = self::generateQuotationId();
            }
        });
    }

    private static function generateQuotationId()
    {
        do {
            $number = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $suffix = '';
            for ($i = 0; $i < 3; $i++) {
                $suffix .= chr(mt_rand(65, 90));
            }
            $quotationId = 'QUO' . $number . $suffix;
        } while (self::where('quotation_id', $quotationId)->exists());

        return $quotationId;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function getFormattedDownPaymentAttribute()
    {
        return 'Rp ' . number_format($this->down_payment, 0, ',', '.');
    }

    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}

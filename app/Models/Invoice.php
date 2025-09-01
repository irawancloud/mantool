<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'invoice_content',
        'invoice_date',
        'invoice_due_date',
        'invoice_amount',
        'ppn',
        'pph23',
        'invoice_status',
        'customer_id',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'invoice_due_date' => 'date',
            'invoice_amount' => 'integer',
            'ppn' => 'boolean',
            'pph23' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        
        static::creating(function ($invoice) {
            if (empty($invoice->invoice_id)) {
                $invoice->invoice_id = self::generateInvoiceId();
            }
        });
    }

    public static function generateInvoiceId(): string
    {
        do {
            $latestInvoice = self::orderBy('id', 'desc')->first();
            $runningNumber = $latestInvoice ? ($latestInvoice->id + 1) : 1;
            
            $randomString = '';
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            for ($i = 0; $i < 3; $i++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            $invoiceId = sprintf('INV%04d%s', $runningNumber, $randomString);
            
        } while (self::where('invoice_id', $invoiceId)->exists());
        
        return $invoiceId;
    }

    public static function findByInvoiceId(string $invoiceId): ?Invoice
    {
        return self::where('invoice_id', $invoiceId)->first();
    }

    public function getRouteKeyName(): string
    {
        return 'invoice_id';
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function scopePaid($query)
    {
        return $query->where('invoice_status', 'Paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('invoice_status', 'Unpaid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('invoice_status', 'Unpaid')
                    ->where('invoice_due_date', '<', now());
    }

    public function getTotalAmountAttribute(): int
    {
        $amount = $this->invoice_amount;
        
        if ($this->ppn) {
            $amount += ($this->invoice_amount * 0.11);
        }
        
        if ($this->pph23) {
            $amount -= ($this->invoice_amount * 0.02);
        }
        
        return $amount;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->invoice_amount, 0, ',', '.');
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }
}

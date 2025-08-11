<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'invoice_number',
        'invoice_date',
        'items',
        'subtotal',
        'gst_type',
        'gst_amount',
        'total',
        'status',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'datetime',
        'items' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check() && empty($model->user_id)) {
                $model->user_id = auth()->id();
            }
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if invoice is fully paid
     */
    public function isPaid()
    {
        return $this->getRemainingAmount() <= 0;
    }

    /**
     * Check if invoice is overdue (15+ days old and unpaid)
     */
    public function isOverdue()
    {
        return $this->invoice_date < now()->subDays(15) && !$this->isPaid();
    }

    /**
     * Get days overdue
     */
    public function getDaysOverdue()
    {
        return max(0, now()->diffInDays($this->invoice_date));
    }

    /**
     * Get remaining amount to be paid
     */
    public function getRemainingAmount()
    {
        $paidAmount = $this->payments->sum('amount');
        return max(0, $this->total - $paidAmount);
    }

    /**
     * Get paid amount
     */
    public function getPaidAmount()
    {
        return $this->payments->sum('amount');
    }
}

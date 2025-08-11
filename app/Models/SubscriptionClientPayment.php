<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionClientPayment extends Model
{
    use HasFactory;

    protected $table = 'subscription_client_payments';

    protected $fillable = [
        'client_id',
        'gst_type',
        'invoice_number',
        'gstin',
        'start_date',
        'end_date',
        'subtotal',
        'gst_amount',
        'total',
        'description',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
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
        return $this->belongsTo(SubscriptionClientList::class, 'client_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get payments for this subscription client payment
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'subscription_client_payment_id');
    }

    /**
     * Check if subscription payment is fully paid
     */
    public function isPaid()
    {
        return $this->getRemainingAmount() <= 0;
    }

    /**
     * Check if subscription payment is overdue (15+ days old and unpaid)
     */
    public function isOverdue()
    {
        return $this->start_date < now()->subDays(15) && !$this->isPaid();
    }

    /**
     * Get days overdue
     */
    public function getDaysOverdue()
    {
        return max(0, now()->diffInDays($this->start_date));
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
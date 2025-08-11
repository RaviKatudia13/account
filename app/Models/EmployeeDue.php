<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDue extends Model
{
    protected $table = 'employee_due';

    protected $fillable = [
        'employee_id', 'date', 'total_amount', 'paid_amount', 'remaining_amount', 'description', 'user_id'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the due is fully paid
     */
    public function isPaid()
    {
        return $this->remaining_amount <= 0;
    }

    /**
     * Check if the due is overdue (more than 15 days old)
     */
    public function isOverdue()
    {
        return $this->date < now()->subDays(15);
    }

    /**
     * Get the number of days overdue
     */
    public function getDaysOverdue()
    {
        return max(0, now()->diffInDays($this->date));
    }
} 
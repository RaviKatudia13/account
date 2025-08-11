<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Invoice;
use App\Models\User;

class PaymentReminder implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $invoice;
    public $user;
    public $daysOverdue;

    /**
     * Create a new event instance.
     */
    public function __construct(Invoice $invoice, User $user, $daysOverdue = 0)
    {
        $this->invoice = $invoice;
        $this->user = $user;
        $this->daysOverdue = $daysOverdue;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->user->id),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        $message = $this->daysOverdue > 0 
            ? "Invoice #{$this->invoice->invoice_number} is {$this->daysOverdue} days overdue."
            : "Payment reminder for Invoice #{$this->invoice->invoice_number}.";

        return [
            'type' => 'payment_reminder',
            'title' => 'Payment Reminder',
            'message' => $message . ' Amount: ₹' . number_format($this->invoice->total, 2),
            'data' => [
                'invoice_id' => $this->invoice->id,
                'invoice_number' => $this->invoice->invoice_number,
                'amount' => $this->invoice->total,
                'client_name' => $this->invoice->client?->name ?? 'Unknown Client',
                'days_overdue' => $this->daysOverdue,
                'due_date' => $this->invoice->invoice_date,
            ],
            'timestamp' => now()->toISOString(),
        ];
    }
}

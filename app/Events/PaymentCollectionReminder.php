<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class PaymentCollectionReminder implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $item;
    public $itemType;
    public $user;
    public $daysOverdue;

    /**
     * Create a new event instance.
     */
    public function __construct($item, $itemType, User $user, $daysOverdue = 0)
    {
        $this->item = $item;
        $this->itemType = $itemType;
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
        $itemName = $this->item->client->name ?? 'Unknown Client';
        $itemTypeText = $this->itemType === 'client_invoice' ? 'Client Invoice' : 'Subscription Payment';
        $invoiceNumber = $this->item->invoice_number;
        
        $message = $this->daysOverdue > 0 
            ? "{$itemTypeText} #{$invoiceNumber} for {$itemName} is {$this->daysOverdue} days overdue."
            : "Payment collection reminder for {$itemTypeText} #{$invoiceNumber} for {$itemName}.";

        return [
            'type' => 'payment_collection_reminder',
            'title' => 'Payment Collection Reminder',
            'message' => $message . ' Amount Due: ₹' . number_format($this->item->getRemainingAmount(), 2),
            'data' => [
                'item_id' => $this->item->id,
                'item_type' => $this->itemType,
                'item_name' => $itemName,
                'invoice_number' => $invoiceNumber,
                'amount_due' => $this->item->getRemainingAmount(),
                'total_amount' => $this->item->total,
                'days_overdue' => $this->daysOverdue,
                'due_date' => $this->itemType === 'client_invoice' ? $this->item->invoice_date : $this->item->start_date,
            ],
            'timestamp' => now()->toISOString(),
        ];
    }
}

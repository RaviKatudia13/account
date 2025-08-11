<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Payment;
use App\Models\User;

class PaymentReceived implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $payment;
    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(Payment $payment, User $user)
    {
        $this->payment = $payment;
        $this->user = $user;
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
        return [
            'type' => 'payment_received',
            'title' => 'Payment Received',
            'message' => 'Payment of ₹' . number_format($this->payment->amount, 2) . ' has been received.',
            'data' => [
                'payment_id' => $this->payment->id,
                'amount' => $this->payment->amount,
                'payment_date' => $this->payment->payment_date,
                'payment_method' => $this->payment->paymentMethod?->name ?? 'Unknown',
            ],
            'timestamp' => now()->toISOString(),
        ];
    }
}

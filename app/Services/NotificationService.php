<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Payment;
use App\Models\Invoice;
use App\Events\PaymentReceived;
use App\Events\InvoiceDue;
use App\Events\PaymentReminder;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /**
     * Create a notification and broadcast it
     */
    public static function createNotification($type, $title, $message, $data = [], $userId = null)
    {
        $userId = $userId ?? Auth::id();
        
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);

        return $notification;
    }

    /**
     * Send payment received notification
     */
    public static function paymentReceived(Payment $payment, User $user = null)
    {
        $user = $user ?? Auth::user();
        
        // Create database notification
        self::createNotification(
            'payment_received',
            'Payment Received',
            'Payment of ₹' . number_format($payment->amount, 2) . ' has been received.',
            [
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
                'payment_date' => $payment->payment_date,
                'payment_method' => $payment->paymentMethod?->name ?? 'Unknown',
            ],
            $user->id
        );

        // Broadcast real-time notification
        event(new PaymentReceived($payment, $user));
    }

    /**
     * Send invoice due notification
     */
    public static function invoiceDue(Invoice $invoice, User $user = null)
    {
        $user = $user ?? Auth::user();
        
        // Create database notification
        self::createNotification(
            'invoice_due',
            'Invoice Due',
            'Invoice #' . $invoice->invoice_number . ' is overdue. Amount: ₹' . number_format($invoice->total, 2),
            [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->total,
                'client_name' => $invoice->client?->name ?? 'Unknown Client',
                'due_date' => $invoice->invoice_date,
            ],
            $user->id
        );

        // Broadcast real-time notification
        event(new InvoiceDue($invoice, $user));
    }

    /**
     * Send payment reminder notification
     */
    public static function paymentReminder(Invoice $invoice, $daysOverdue = 0, User $user = null)
    {
        $user = $user ?? Auth::user();
        
        $message = $daysOverdue > 0 
            ? "Invoice #{$invoice->invoice_number} is {$daysOverdue} days overdue."
            : "Payment reminder for Invoice #{$invoice->invoice_number}.";

        // Create database notification
        self::createNotification(
            'payment_reminder',
            'Payment Reminder',
            $message . ' Amount: ₹' . number_format($invoice->total, 2),
            [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->total,
                'client_name' => $invoice->client?->name ?? 'Unknown Client',
                'days_overdue' => $daysOverdue,
                'due_date' => $invoice->invoice_date,
            ],
            $user->id
        );

        // Broadcast real-time notification
        event(new PaymentReminder($invoice, $user, $daysOverdue));
    }

    /**
     * Get unread notifications for a user
     */
    public static function getUnreadNotifications(User $user = null)
    {
        $user = $user ?? Auth::user();
        return $user->notifications()->unread()->orderBy('created_at', 'desc')->get();
    }

    /**
     * Mark notification as read
     */
    public static function markAsRead($notificationId, User $user = null)
    {
        $user = $user ?? Auth::user();
        $notification = $user->notifications()->find($notificationId);
        
        if ($notification) {
            $notification->markAsRead();
        }
        
        return $notification;
    }

    /**
     * Mark all notifications as read
     */
    public static function markAllAsRead(User $user = null)
    {
        $user = $user ?? Auth::user();
        return $user->notifications()->unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Send due reminder notification
     */
    public static function dueReminder($due, $dueType, User $user, $daysOverdue = 0)
    {
        $dueName = $dueType === 'employee' ? $due->employee->name : $due->vendor->name;
        $dueTypeText = ucfirst($dueType);
        
        $message = $daysOverdue > 0 
            ? "{$dueTypeText} due for {$dueName} is {$daysOverdue} days overdue."
            : "Payment reminder for {$dueTypeText} due for {$dueName}.";

        // Create database notification
        self::createNotification(
            'due_reminder',
            'Due Payment Reminder',
            $message . ' Amount: ₹' . number_format($due->remaining_amount, 2),
            [
                'due_id' => $due->id,
                'due_type' => $dueType,
                'due_name' => $dueName,
                'amount' => $due->remaining_amount,
                'total_amount' => $due->total_amount,
                'paid_amount' => $due->paid_amount,
                'days_overdue' => $daysOverdue,
                'due_date' => $due->date,
                'description' => $due->description,
            ],
            $user->id
        );

        // Broadcast real-time notification
        event(new PaymentReminder(null, $user, $daysOverdue));
    }

    public static function paymentCollectionReminder($item, $itemType, User $user, $daysOverdue = 0)
    {
        $itemName = $itemType === 'client_invoice' ? $item->client->name : $item->client->name;
        $itemTypeText = $itemType === 'client_invoice' ? 'Client Invoice' : 'Subscription Payment';
        $invoiceNumber = $item->invoice_number;

        $message = $daysOverdue > 0
            ? "{$itemTypeText} #{$invoiceNumber} for {$itemName} is {$daysOverdue} days overdue."
            : "Payment collection reminder for {$itemTypeText} #{$invoiceNumber} for {$itemName}.";

        self::createNotification(
            'payment_collection_reminder',
            'Payment Collection Reminder',
            $message . ' Amount Due: ₹' . number_format($item->getRemainingAmount(), 2),
            [
                'item_id' => $item->id,
                'item_type' => $itemType,
                'item_name' => $itemName,
                'invoice_number' => $invoiceNumber,
                'amount_due' => $item->getRemainingAmount(),
                'total_amount' => $item->total,
                'paid_amount' => $item->getPaidAmount(),
                'days_overdue' => $daysOverdue,
                'due_date' => $itemType === 'client_invoice' ? $item->invoice_date : $item->start_date,
                'description' => $item->notes ?? $item->description,
            ],
            $user->id
        );

        event(new \App\Events\PaymentCollectionReminder($item, $itemType, $user, $daysOverdue));
    }
}

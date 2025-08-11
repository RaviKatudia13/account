<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\SubscriptionClientPayment;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;

class SendPaymentCollectionReminders extends Command
{
    protected $signature = 'payments:send-collection-reminders';
    protected $description = 'Send daily reminders for unpaid client invoices and subscription client payments after 15 days';

    public function handle()
    {
        $this->info('Checking for unpaid client invoices and subscription payments that are 15+ days old...');
        $cutoffDate = Carbon::now()->subDays(15);
        $sentCount = 0;

        $this->info('Checking client invoices...');
        $unpaidInvoices = Invoice::where('invoice_date', '<', $cutoffDate)
            ->with(['client', 'user', 'payments'])
            ->get()
            ->filter(function ($invoice) {
                return $invoice->getRemainingAmount() > 0;
            });

        $this->info("Found {$unpaidInvoices->count()} unpaid client invoices.");

        foreach ($unpaidInvoices as $invoice) {
            $daysOverdue = $invoice->getDaysOverdue();
            if ($invoice->user) {
                NotificationService::paymentCollectionReminder($invoice, 'client_invoice', $invoice->user, $daysOverdue);
                $sentCount++;
                $this->line("Sent reminder for Client Invoice #{$invoice->invoice_number} - {$invoice->client->name} (overdue by {$daysOverdue} days)");
            }
        }

        $this->info('Checking subscription client payments...');
        $unpaidSubscriptionPayments = SubscriptionClientPayment::where('start_date', '<', $cutoffDate)
            ->with(['client', 'user', 'payments'])
            ->get()
            ->filter(function ($payment) {
                return $payment->getRemainingAmount() > 0;
            });

        $this->info("Found {$unpaidSubscriptionPayments->count()} unpaid subscription client payments.");

        foreach ($unpaidSubscriptionPayments as $payment) {
            $daysOverdue = $payment->getDaysOverdue();
            if ($payment->user) {
                NotificationService::paymentCollectionReminder($payment, 'subscription_client_payment', $payment->user, $daysOverdue);
                $sentCount++;
                $this->line("Sent reminder for Subscription Payment #{$payment->invoice_number} - {$payment->client->name} (overdue by {$daysOverdue} days)");
            }
        }

        $this->info("Sent {$sentCount} payment collection reminders total.");
        return Command::SUCCESS;
    }
}

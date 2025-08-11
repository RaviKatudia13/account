<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;

class SendPaymentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:send-reminders {--days=7 : Number of days overdue to check}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send payment reminders for overdue invoices';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $daysOverdue = $this->option('days');
        $cutoffDate = Carbon::now()->subDays($daysOverdue);
        
        $this->info("Checking for invoices overdue by {$daysOverdue} days or more...");
        
        // Get all overdue invoices
        $overdueInvoices = Invoice::where('status', '!=', 'Paid')
            ->where('invoice_date', '<', $cutoffDate)
            ->with(['client', 'user'])
            ->get();
        
        $this->info("Found {$overdueInvoices->count()} overdue invoices.");
        
        $sentCount = 0;
        
        foreach ($overdueInvoices as $invoice) {
            $daysOverdue = Carbon::parse($invoice->invoice_date)->diffInDays(Carbon::now());
            
            // Send notification to the invoice owner
            if ($invoice->user) {
                NotificationService::paymentReminder($invoice, $invoice->user, $daysOverdue);
                $sentCount++;
                
                $this->line("Sent reminder for Invoice #{$invoice->invoice_number} (overdue by {$daysOverdue} days)");
            }
        }
        
        $this->info("Sent {$sentCount} payment reminders.");
        
        return Command::SUCCESS;
    }
}

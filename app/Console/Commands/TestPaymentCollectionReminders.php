<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\SubscriptionClientPayment;
use App\Models\Client;
use App\Models\SubscriptionClientList;
use App\Models\User;
use Carbon\Carbon;

class TestPaymentCollectionReminders extends Command
{
    protected $signature = 'payments:test {--days=20 : Number of days to set the invoice/payment date back}';
    protected $description = 'Create test overdue client invoices and subscription client payments for testing the payment collection reminder system';

    public function handle()
    {
        $days = $this->option('days');

        if ($days < 15) {
            $this->error('Days must be at least 15 to trigger overdue reminders!');
            return Command::FAILURE;
        }

        $this->info("Creating test overdue client invoices and subscription payments that are {$days} days old...");

        $user = User::first();
        if (!$user) {
            $this->error('No users found in the system!');
            return Command::FAILURE;
        }

        // Create test overdue client invoice
        $client = Client::first();
        if ($client) {
            $testInvoice = Invoice::create([
                'client_id' => $client->id,
                'invoice_number' => 'TEST-' . time(),
                'invoice_date' => Carbon::now()->subDays($days),
                'items' => json_encode([['name' => 'Test Service', 'amount' => 1000]]),
                'subtotal' => 1000.00,
                'gst_type' => 'CGST+SGST',
                'gst_amount' => 180.00,
                'total' => 1180.00,
                'status' => 'Pending',
                'notes' => "Test overdue invoice created for testing - {$days} days old",
                'user_id' => $user->id,
            ]);
            $this->info("Created test client invoice #{$testInvoice->invoice_number} for {$client->name} ({$days} days old)");
        } else {
            $this->warn('No clients found in the system');
        }

        // Create test overdue subscription client payment
        $subscriptionClient = SubscriptionClientList::first();
        if ($subscriptionClient) {
            $testPayment = SubscriptionClientPayment::create([
                'client_id' => $subscriptionClient->id,
                'gst_type' => 'CGST+SGST',
                'invoice_number' => 'SUB-TEST-' . time(),
                'gstin' => 'TEST123456789',
                'start_date' => Carbon::now()->subDays($days),
                'end_date' => Carbon::now()->addDays(30),
                'subtotal' => 2000.00,
                'gst_amount' => 360.00,
                'total' => 2360.00,
                'description' => "Test overdue subscription payment created for testing - {$days} days old",
                'user_id' => $user->id,
            ]);
            $this->info("Created test subscription client payment #{$testPayment->invoice_number} for {$subscriptionClient->name} ({$days} days old)");
        } else {
            $this->warn('No subscription clients found in the system');
        }

        $this->info('Test overdue invoices and payments created successfully!');
        $this->info('Now run: php artisan payments:send-collection-reminders');
        return Command::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmployeeDue;
use App\Models\VendorDue;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;

class SendDueReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dues:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily reminders for unpaid employee and vendor dues after 15 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for unpaid dues that are 15+ days old...');
        
        $cutoffDate = Carbon::now()->subDays(15);
        $sentCount = 0;
        
        // Check Employee Dues
        $this->info('Checking employee dues...');
        $unpaidEmployeeDues = EmployeeDue::where('remaining_amount', '>', 0)
            ->where('date', '<', $cutoffDate)
            ->with(['employee', 'user'])
            ->get();
            
        $this->info("Found {$unpaidEmployeeDues->count()} unpaid employee dues.");
        
        foreach ($unpaidEmployeeDues as $due) {
            $daysOverdue = Carbon::parse($due->date)->diffInDays(Carbon::now());
            
            if ($due->user) {
                NotificationService::dueReminder($due, 'employee', $due->user, $daysOverdue);
                $sentCount++;
                
                $this->line("Sent reminder for Employee Due #{$due->id} - {$due->employee->name} (overdue by {$daysOverdue} days)");
            }
        }
        
        // Check Vendor Dues
        $this->info('Checking vendor dues...');
        $unpaidVendorDues = VendorDue::where('remaining_amount', '>', 0)
            ->where('date', '<', $cutoffDate)
            ->with(['vendor', 'user'])
            ->get();
            
        $this->info("Found {$unpaidVendorDues->count()} unpaid vendor dues.");
        
        foreach ($unpaidVendorDues as $due) {
            $daysOverdue = Carbon::parse($due->date)->diffInDays(Carbon::now());
            
            if ($due->user) {
                NotificationService::dueReminder($due, 'vendor', $due->user, $daysOverdue);
                $sentCount++;
                
                $this->line("Sent reminder for Vendor Due #{$due->id} - {$due->vendor->name} (overdue by {$daysOverdue} days)");
            }
        }
        
        $this->info("Sent {$sentCount} due reminders total.");
        return Command::SUCCESS;
    }
}

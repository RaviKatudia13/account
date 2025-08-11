<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmployeeDue;
use App\Models\VendorDue;
use App\Models\User;
use Carbon\Carbon;

class TestDueReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dues:test {--days=20 : Number of days to set the due date back}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test overdue dues for testing the reminder system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        
        if ($days < 15) {
            $this->error('Days must be at least 15 to trigger overdue reminders!');
            return Command::FAILURE;
        }
        
        $this->info("Creating test overdue dues that are {$days} days old...");
        
        // Get the first user
        $user = User::first();
        if (!$user) {
            $this->error('No users found in the system!');
            return Command::FAILURE;
        }
        
        // Get the first employee
        $employee = \App\Models\Employee::first();
        if ($employee) {
            $testDue = EmployeeDue::create([
                'employee_id' => $employee->id,
                'date' => Carbon::now()->subDays($days),
                'total_amount' => 1500.00,
                'paid_amount' => 0.00,
                'remaining_amount' => 1500.00,
                'description' => "Test overdue due created for testing - {$days} days old",
                'user_id' => $user->id,
            ]);
            
            $this->info("Created test employee due #{$testDue->id} for {$employee->name} ({$days} days old)");
        } else {
            $this->warn('No employees found in the system');
        }
        
        // Get the first vendor
        $vendor = \App\Models\Vendor::first();
        if ($vendor) {
            $testDue = VendorDue::create([
                'vendor_id' => $vendor->id,
                'date' => Carbon::now()->subDays($days),
                'total_amount' => 2500.00,
                'paid_amount' => 500.00,
                'remaining_amount' => 2000.00,
                'description' => "Test overdue vendor due created for testing - {$days} days old",
                'user_id' => $user->id,
            ]);
            
            $this->info("Created test vendor due #{$testDue->id} for {$vendor->name} ({$days} days old)");
        } else {
            $this->warn('No vendors found in the system');
        }
        
        $this->info('Test dues created successfully!');
        $this->info('Now run: php artisan dues:send-reminders');
        
        return Command::SUCCESS;
    }
}

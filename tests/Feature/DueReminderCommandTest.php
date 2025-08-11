<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Employee;
use App\Models\Vendor;
use App\Models\EmployeeDue;
use App\Models\VendorDue;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class DueReminderCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_sends_reminders_for_overdue_employee_dues()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create an employee
        $employee = Employee::factory()->create();
        
        // Create an overdue employee due (20 days old)
        $overdueDue = EmployeeDue::create([
            'employee_id' => $employee->id,
            'date' => Carbon::now()->subDays(20),
            'total_amount' => 1000.00,
            'paid_amount' => 0.00,
            'remaining_amount' => 1000.00,
            'description' => 'Test overdue due',
            'user_id' => $user->id,
        ]);
        
        // Create a recent due (10 days old) - should not trigger reminder
        $recentDue = EmployeeDue::create([
            'employee_id' => $employee->id,
            'date' => Carbon::now()->subDays(10),
            'total_amount' => 500.00,
            'paid_amount' => 0.00,
            'remaining_amount' => 500.00,
            'description' => 'Test recent due',
            'user_id' => $user->id,
        ]);
        
        // Run the command
        $this->artisan('dues:send-reminders')
            ->expectsOutput('Checking for unpaid dues that are 15+ days old...')
            ->expectsOutput('Checking employee dues...')
            ->expectsOutput('Found 1 unpaid employee dues.')
            ->expectsOutput('Checking vendor dues...')
            ->expectsOutput('Found 0 unpaid vendor dues.')
            ->expectsOutput('Sent 1 due reminders total.')
            ->assertExitCode(0);
        
        // Check that notification was created
        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'type' => 'due_reminder',
            'title' => 'Due Payment Reminder',
        ]);
        
        // Check that only overdue due triggered notification
        $notification = Notification::where('type', 'due_reminder')->first();
        $this->assertStringContainsString('Employee due for', $notification->message);
        $this->assertStringContainsString('20 days overdue', $notification->message);
    }

    public function test_command_sends_reminders_for_overdue_vendor_dues()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create a vendor
        $vendor = Vendor::factory()->create();
        
        // Create an overdue vendor due (18 days old)
        $overdueDue = VendorDue::create([
            'vendor_id' => $vendor->id,
            'date' => Carbon::now()->subDays(18),
            'total_amount' => 2000.00,
            'paid_amount' => 500.00,
            'remaining_amount' => 1500.00,
            'description' => 'Test overdue vendor due',
            'user_id' => $user->id,
        ]);
        
        // Run the command
        $this->artisan('dues:send-reminders')
            ->expectsOutput('Checking for unpaid dues that are 15+ days old...')
            ->expectsOutput('Checking employee dues...')
            ->expectsOutput('Found 0 unpaid employee dues.')
            ->expectsOutput('Checking vendor dues...')
            ->expectsOutput('Found 1 unpaid vendor dues.')
            ->expectsOutput('Sent 1 due reminders total.')
            ->assertExitCode(0);
        
        // Check that notification was created
        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'type' => 'due_reminder',
            'title' => 'Due Payment Reminder',
        ]);
        
        // Check notification content
        $notification = Notification::where('type', 'due_reminder')->first();
        $this->assertStringContainsString('Vendor due for', $notification->message);
        $this->assertStringContainsString('18 days overdue', $notification->message);
        $this->assertStringContainsString('₹1,500.00', $notification->message);
    }

    public function test_command_does_not_send_reminders_for_paid_dues()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create an employee
        $employee = Employee::factory()->create();
        
        // Create a paid due (25 days old but fully paid)
        $paidDue = EmployeeDue::create([
            'employee_id' => $employee->id,
            'date' => Carbon::now()->subDays(25),
            'total_amount' => 1000.00,
            'paid_amount' => 1000.00,
            'remaining_amount' => 0.00,
            'description' => 'Test paid due',
            'user_id' => $user->id,
        ]);
        
        // Run the command
        $this->artisan('dues:send-reminders')
            ->expectsOutput('Checking for unpaid dues that are 15+ days old...')
            ->expectsOutput('Checking employee dues...')
            ->expectsOutput('Found 0 unpaid employee dues.')
            ->expectsOutput('Checking vendor dues...')
            ->expectsOutput('Found 0 unpaid vendor dues.')
            ->expectsOutput('Sent 0 due reminders total.')
            ->assertExitCode(0);
        
        // Check that no notification was created
        $this->assertDatabaseMissing('notifications', [
            'type' => 'due_reminder',
        ]);
    }
}

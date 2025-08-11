# 🔔 Due Reminder System

Automatically sends daily reminders for unpaid employee and vendor dues that are 15 days or older.

## ✨ Features
- ⏰ Daily reminders at 9:00 AM
- 🗓️ 15+ day threshold
- 👥 Employee and vendor dues
- 🧮 Smart filtering of unpaid dues (`remaining_amount > 0`)
- 🖥️ Admin dashboard to monitor and act
- 🧭 Manual reminder actions
- 🔔 Real-time notifications

## 🧠 How It Works
1. Scheduler runs daily at 09:00
2. System finds all unpaid dues older than 15 days
3. Database notifications are created per due
4. The creating user is notified

## 🧰 Commands

### Main
```bash
php artisan dues:send-reminders
```

### Test Data
```bash
# Create test overdue dues (20 days by default)
php artisan dues:test

# Create test overdue dues with custom age
php artisan dues:test --days=25
```

## 🖥️ Admin Panel
Visit `/admin/due-reminders`.

### Dashboard
- Overview cards (counts and totals)
- Employee dues table
- Vendor dues table
- Manual reminder actions
- Real-time updates

## 🗄️ Data Model

### `EmployeeDue`
- `employee_id`, `date`, `total_amount`, `paid_amount`, `remaining_amount`, `description`, `user_id`

### `VendorDue`
- `vendor_id`, `date`, `total_amount`, `paid_amount`, `remaining_amount`, `description`, `user_id`

## 🧩 Helper Methods
```php
// Is fully paid?
$due->isPaid();

// Is overdue (> 15 days)?
$due->isOverdue();

// Number of days overdue
$due->getDaysOverdue();
```

## 📣 Notification Service
Uses `NotificationService::dueReminder()` with:
- Type: `due_reminder`
- Title: "Due Payment Reminder"
- Message: type, name, days overdue, and amount
- Data: full payload for UI

## 🗓️ Scheduling
In `app/Console/Kernel.php`:
```php
$schedule->command('dues:send-reminders')
    ->dailyAt('09:00')
    ->withoutOverlapping()
    ->runInBackground();
```

## 🧪 Testing
```bash
php artisan test --filter=DueReminderCommandTest
```

## 🔍 Manual Testing
1. Create data: `php artisan dues:test --days=20`
2. Run reminders: `php artisan dues:send-reminders`
3. Verify UI (`/admin/due-reminders`) and DB notifications

## 🛠️ Troubleshooting
### Command not running
- Run scheduler: `php artisan schedule:work`
- Ensure cron is configured on server
- Check `storage/logs/laravel.log`

### No reminders sent
- Ensure `remaining_amount > 0`
- Verify due dates are older than 15 days
- Confirm users exist for those dues

### Database issues
- Run migrations: `php artisan migrate`
- Verify schema and foreign keys

## 🔒 Security
- Routes protected by auth middleware
- CSRF protection for AJAX
- Users see only their own dues
- Input validation everywhere

## ⚡ Performance
- DB indexes on date and remaining_amount
- Eager load relationships
- Background processing
- Efficient WHERE clauses

## 🔮 Future Enhancements
- Email alongside in-app notifications
- SMS reminders
- Escalation for very old dues
- Gateway integrations for quick pay
- Payment tracking and history
- Customizable schedules
- Bulk reminder actions

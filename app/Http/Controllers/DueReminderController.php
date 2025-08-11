<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeDue;
use App\Models\VendorDue;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DueReminderController extends Controller
{
    /**
     * Display overdue dues dashboard
     */
    public function index()
    {
        $cutoffDate = Carbon::now()->subDays(15);
        
        // Get overdue employee dues
        $overdueEmployeeDues = EmployeeDue::where('remaining_amount', '>', 0)
            ->where('date', '<', $cutoffDate)
            ->with(['employee', 'user'])
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($due) {
                $due->days_overdue = Carbon::parse($due->date)->diffInDays(Carbon::now());
                return $due;
            });
            
        // Get overdue vendor dues
        $overdueVendorDues = VendorDue::where('remaining_amount', '>', 0)
            ->where('date', '<', $cutoffDate)
            ->with(['vendor', 'user'])
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($due) {
                $due->days_overdue = Carbon::parse($due->date)->diffInDays(Carbon::now());
                return $due;
            });
            
        $totalOverdueAmount = $overdueEmployeeDues->sum('remaining_amount') + $overdueVendorDues->sum('remaining_amount');
        
        return view('admin.dues.overdue', compact('overdueEmployeeDues', 'overdueVendorDues', 'totalOverdueAmount'));
    }
    
    /**
     * Send manual reminder for a specific due
     */
    public function sendReminder(Request $request, $type, $id)
    {
        $due = null;
        $dueType = null;
        
        if ($type === 'employee') {
            $due = EmployeeDue::with(['employee', 'user'])->findOrFail($id);
            $dueType = 'employee';
        } elseif ($type === 'vendor') {
            $due = VendorDue::with(['vendor', 'user'])->findOrFail($id);
            $dueType = 'vendor';
        } else {
            return response()->json(['error' => 'Invalid due type'], 400);
        }
        
        if ($due->remaining_amount <= 0) {
            return response()->json(['error' => 'Due is already paid'], 400);
        }
        
        $daysOverdue = Carbon::parse($due->date)->diffInDays(Carbon::now());
        
        // Send reminder
        NotificationService::dueReminder($due, $dueType, $due->user, $daysOverdue);
        
        return response()->json([
            'success' => true,
            'message' => 'Reminder sent successfully',
            'days_overdue' => $daysOverdue
        ]);
    }
    
    /**
     * Get overdue dues count for dashboard
     */
    public function getOverdueCount()
    {
        $cutoffDate = Carbon::now()->subDays(15);
        
        $employeeCount = EmployeeDue::where('remaining_amount', '>', 0)
            ->where('date', '<', $cutoffDate)
            ->count();
            
        $vendorCount = VendorDue::where('remaining_amount', '>', 0)
            ->where('date', '<', $cutoffDate)
            ->count();
            
        return response()->json([
            'employee_overdue_count' => $employeeCount,
            'vendor_overdue_count' => $vendorCount,
            'total_overdue_count' => $employeeCount + $vendorCount
        ]);
    }
}

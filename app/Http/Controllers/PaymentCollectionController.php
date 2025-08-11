<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\SubscriptionClientPayment;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PaymentCollectionController extends Controller
{
    /**
     * Display overdue payments dashboard
     */
    public function index()
    {
        $cutoffDate = Carbon::now()->subDays(15);
        
        // Get overdue client invoices
        $overdueInvoices = Invoice::where('invoice_date', '<', $cutoffDate)
            ->with(['client', 'user', 'payments'])
            ->orderBy('invoice_date', 'asc')
            ->get()
            ->filter(function ($invoice) {
                return $invoice->getRemainingAmount() > 0;
            })
            ->map(function ($invoice) {
                $invoice->days_overdue = $invoice->getDaysOverdue();
                $invoice->remaining_amount = $invoice->getRemainingAmount();
                $invoice->paid_amount = $invoice->getPaidAmount();
                return $invoice;
            });
            
        // Get overdue subscription client payments
        $overdueSubscriptionPayments = SubscriptionClientPayment::where('start_date', '<', $cutoffDate)
            ->with(['client', 'user', 'payments'])
            ->orderBy('start_date', 'asc')
            ->get()
            ->filter(function ($payment) {
                return $payment->getRemainingAmount() > 0;
            })
            ->map(function ($payment) {
                $payment->days_overdue = $payment->getDaysOverdue();
                $payment->remaining_amount = $payment->getRemainingAmount();
                $payment->paid_amount = $payment->getPaidAmount();
                return $payment;
            });
            
        $totalOverdueAmount = $overdueInvoices->sum('remaining_amount') + $overdueSubscriptionPayments->sum('remaining_amount');
        
        return view('admin.payments.overdue', compact('overdueInvoices', 'overdueSubscriptionPayments', 'totalOverdueAmount'));
    }
    
    /**
     * Send manual reminder for a specific overdue payment
     */
    public function sendReminder(Request $request, $type, $id)
    {
        $item = null;
        $itemType = null;
        
        if ($type === 'invoice') {
            $item = Invoice::with(['client', 'user', 'payments'])->findOrFail($id);
            $itemType = 'client_invoice';
        } elseif ($type === 'subscription') {
            $item = SubscriptionClientPayment::with(['client', 'user', 'payments'])->findOrFail($id);
            $itemType = 'subscription_client_payment';
        } else {
            return response()->json(['error' => 'Invalid payment type'], 400);
        }
        
        if ($item->getRemainingAmount() <= 0) {
            return response()->json(['error' => 'Payment is already fully collected'], 400);
        }
        
        $daysOverdue = $item->getDaysOverdue();
        
        // Send reminder
        NotificationService::paymentCollectionReminder($item, $itemType, $item->user, $daysOverdue);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment collection reminder sent successfully',
            'days_overdue' => $daysOverdue
        ]);
    }
    
    /**
     * Get overdue payments count for dashboard
     */
    public function getOverdueCount()
    {
        $cutoffDate = Carbon::now()->subDays(15);
        
        $invoiceCount = Invoice::where('invoice_date', '<', $cutoffDate)
            ->with(['payments'])
            ->get()
            ->filter(function ($invoice) {
                return $invoice->getRemainingAmount() > 0;
            })
            ->count();
            
        $subscriptionCount = SubscriptionClientPayment::where('start_date', '<', $cutoffDate)
            ->with(['payments'])
            ->get()
            ->filter(function ($payment) {
                return $payment->getRemainingAmount() > 0;
            })
            ->count();
            
        return response()->json([
            'invoice_overdue_count' => $invoiceCount,
            'subscription_overdue_count' => $subscriptionCount,
            'total_overdue_count' => $invoiceCount + $subscriptionCount
        ]);
    }
}

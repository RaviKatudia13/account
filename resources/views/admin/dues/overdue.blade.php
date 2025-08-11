@extends('layouts.admin')

@section('title', 'Overdue Dues')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Overdue Dues</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Overdue Dues</li>
    </ol>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $overdueEmployeeDues->count() }}</h4>
                            <div>Employee Dues</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $overdueVendorDues->count() }}</h4>
                            <div>Vendor Dues</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">₹{{ number_format($totalOverdueAmount, 2) }}</h4>
                            <div>Total Overdue</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-rupee-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $overdueEmployeeDues->count() + $overdueVendorDues->count() }}</h4>
                            <div>Total Dues</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Dues -->
    @if($overdueEmployeeDues->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-user-clock me-1"></i>
            Overdue Employee Dues
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Remaining</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueEmployeeDues as $due)
                        <tr>
                            <td>{{ $due->employee->name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($due->date)->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $due->days_overdue }} days</span>
                            </td>
                            <td>₹{{ number_format($due->total_amount, 2) }}</td>
                            <td>₹{{ number_format($due->paid_amount, 2) }}</td>
                            <td>₹{{ number_format($due->remaining_amount, 2) }}</td>
                            <td>{{ $due->description ?? 'N/A' }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning send-reminder-btn" 
                                        data-type="employee" 
                                        data-id="{{ $due->id }}">
                                    <i class="fas fa-bell"></i> Send Reminder
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Vendor Dues -->
    @if($overdueVendorDues->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-building me-1"></i>
            Overdue Vendor Dues
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Remaining</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueVendorDues as $due)
                        <tr>
                            <td>{{ $due->vendor->name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($due->date)->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $due->days_overdue }} days</span>
                            </td>
                            <td>₹{{ number_format($due->total_amount, 2) }}</td>
                            <td>₹{{ number_format($due->paid_amount, 2) }}</td>
                            <td>₹{{ number_format($due->remaining_amount, 2) }}</td>
                            <td>{{ $due->description ?? 'N/A' }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning send-reminder-btn" 
                                        data-type="vendor" 
                                        data-id="{{ $due->id }}">
                                    <i class="fas fa-bell"></i> Send Reminder
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($overdueEmployeeDues->count() == 0 && $overdueVendorDues->count() == 0)
    <div class="card mb-4">
        <div class="card-body text-center">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <h4>No Overdue Dues!</h4>
            <p class="text-muted">All dues are up to date or have been paid.</p>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.send-reminder-btn').click(function() {
        const type = $(this).data('type');
        const id = $(this).data('id');
        const btn = $(this);
        
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
        
        $.ajax({
            url: `/admin/due-reminders/${type}/${id}/send-reminder`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                btn.removeClass('btn-warning').addClass('btn-success')
                    .html('<i class="fas fa-check"></i> Sent');
                
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Reminder Sent!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fas fa-bell"></i> Send Reminder');
                
                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.error || 'Failed to send reminder',
                });
            }
        });
    });
});
</script>
@endpush

@props(['vendorDue'])

<div class="modal fade" id="vendorDuePaymentModal" tabindex="-1" aria-labelledby="vendorDuePaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vendorDuePaymentModalLabel">Pay Vendor Due - {{ $vendorDue->vendor->name ?? 'Vendor' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Due Details</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Vendor:</strong> {{ $vendorDue->vendor->name ?? 'N/A' }}</p>
                                <p><strong>Due Date:</strong> {{ $vendorDue->date }}</p>
                                <p><strong>Description:</strong> {{ $vendorDue->description ?? 'N/A' }}</p>
                                <p><strong>Remaining Amount:</strong> ₹{{ number_format($vendorDue->remaining_amount, 2) }}</p>
                                <p><strong>Paid Amount:</strong> ₹{{ number_format($vendorDue->paid_amount, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <form action="{{ route('admin.vendor-due.pay', $vendorDue->id) }}" method="POST">
                            @csrf
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Record Payment</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Amount</label>
                                        <input type="number" class="form-control" name="amount" id="amount" max="{{ $vendorDue->remaining_amount }}" min="1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_date" class="form-label">Payment Date</label>
                                        <input type="date" class="form-control" name="payment_date" id="payment_date" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_mode" class="form-label">Payment Mode</label>
                                        <select class="form-control" name="payment_mode" id="payment_mode" required>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_id" class="form-label">Account</label>
                                        <select class="form-control" name="account_id" id="account_id" required>
                                            <option value="">Select Account</option>
                                            @foreach(\App\Models\Account::all() as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="remarks" class="form-label">Remarks</label>
                                        <textarea class="form-control" name="remarks" id="remarks" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Record Payment</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Form submission handler
document.addEventListener('DOMContentLoaded', function() {
    const vendorDueForm = document.querySelector('#vendorDuePaymentModal form');
    if (vendorDueForm) {
        vendorDueForm.addEventListener('submit', function(e) {
            // You can add form validation here if needed
            showSuccess('Processing payment...');
        });
    }
});


function showSuccess(message) {
    // Create success toast
    const toast = document.createElement('div');
    toast.className = 'position-fixed top-0 end-0 p-3';
    toast.style.zIndex = '9999';
    toast.innerHTML = `
        <div class="toast show" role="alert">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 5000);
}

function showError(message) {
    // Create error toast
    const toast = document.createElement('div');
    toast.className = 'position-fixed top-0 end-0 p-3';
    toast.style.zIndex = '9999';
    toast.innerHTML = `
        <div class="toast show" role="alert">
            <div class="toast-header bg-danger text-white">
                <strong class="me-auto">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 5000);
}
</script>

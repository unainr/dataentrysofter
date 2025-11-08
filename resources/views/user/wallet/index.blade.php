@extends('layouts.app')

@section('title', 'My Wallet')

@section('content')
<div class="container">
    <!-- Wallet Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-wallet"></i> My Wallet</h1>
            </div>
        </div>
    </div>

    @if($wallet && $wallet->is_active)
    <!-- Wallet Balance Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white wallet-card">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                    <h3>PKR {{ number_format($wallet->assigned_amount, 2) }}</h3>
                    <p class="mb-0">Assigned Amount</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white wallet-card">
                <div class="card-body text-center">
                    <i class="fas fa-piggy-bank fa-3x mb-3"></i>
                    <h3 id="remainingAmount">PKR {{ number_format($wallet->remaining_amount, 2) }}</h3>
                    <p class="mb-0">Available Balance</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white wallet-card">
                <div class="card-body text-center">
                    <i class="fas fa-credit-card fa-3x mb-3"></i>
                    <h3 id="spentAmount">PKR {{ number_format($wallet->spent_amount, 2) }}</h3>
                    <p class="mb-0">Total Spent</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Spending Progress</h5>
                    @php
                        $spentPercentage = $wallet->assigned_amount > 0 ? ($wallet->spent_amount / $wallet->assigned_amount) * 100 : 0;
                    @endphp
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar progress-bar-striped" 
                             id="progressBar"
                             role="progressbar" 
                             style="width: {{ $spentPercentage }}%"
                             aria-valuenow="{{ $spentPercentage }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ number_format($spentPercentage, 1) }}%
                        </div>
                    </div>
                    <div class="d-flex justify-content-between text-muted">
                        <small id="spentText">Spent: PKR {{ number_format($wallet->spent_amount, 2) }}</small>
                        <small id="remainingText">Remaining: PKR {{ number_format($wallet->remaining_amount, 2) }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Payment Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Make Payment</h5>
                </div>
                <div class="card-body">
                    <div id="alertContainer"></div>
                    <form id="paymentForm" class="row">
                        @csrf
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="paymentAmount">Amount (PKR)</label>
                                <input type="number" class="form-control" id="paymentAmount" 
                                       min="0.01" max="{{ $wallet->remaining_amount }}" step="0.01" 
                                       placeholder="Enter amount" required>
                                <div class="invalid-feedback"></div>
                                <small class="form-text text-muted">
                                    Available: PKR <span id="availableAmount">{{ number_format($wallet->remaining_amount, 2) }}</span>
                                </small>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="paymentDescription">Description</label>
                                <input type="text" class="form-control" id="paymentDescription" 
                                       placeholder="Payment description" maxlength="255">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-success btn-block" id="paymentBtn">
                                    <i class="fas fa-credit-card"></i> Pay Now
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- No Wallet Message -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-wallet fa-5x text-muted mb-4"></i>
                    <h3 class="text-muted">No Active Wallet</h3>
                    <p class="text-muted">You don't have an active wallet assigned yet. Please contact your administrator to assign a wallet.</p>
                    <button class="btn btn-primary" onclick="location.reload()">
                        <i class="fas fa-refresh"></i> Refresh Page
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Transaction History -->
    @if(isset($transactions) && $transactions->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Transaction History</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="transactionsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <code>{{ $transaction->transaction_id }}</code>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ $transaction->type === 'debit' ? 'text-danger' : 'text-success' }}">
                                            {{ $transaction->type === 'debit' ? '-' : '+' }}PKR {{ number_format($transaction->amount, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($transaction->type === 'debit')
                                            <span class="badge badge-danger">Payment</span>
                                        @else
                                            <span class="badge badge-success">Credit</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->description ?: 'No description' }}</td>
                                    <td>
                                        @switch($transaction->status)
                                            @case('success')
                                                <span class="badge badge-success">Success</span>
                                                @break
                                            @case('pending')
                                                <span class="badge badge-warning">Pending</span>
                                                @break
                                            @case('failed')
                                                <span class="badge badge-danger">Failed</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge badge-secondary">Cancelled</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>{{ $transaction->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($transactions->count() >= 20)
                    <div class="text-center mt-3">
                        <button class="btn btn-outline-primary" onclick="loadMoreTransactions()">
                            <i class="fas fa-plus"></i> Load More Transactions
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Payment Success Modal -->
<div class="modal fade" id="paymentSuccessModal" tabindex="-1" role="dialog" aria-labelledby="paymentSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="paymentSuccessModalLabel">
                    <i class="fas fa-check-circle"></i> Payment Successful
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="paymentSuccessContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Error Modal -->
<div class="modal fade" id="paymentErrorModal" tabindex="-1" role="dialog" aria-labelledby="paymentErrorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="paymentErrorModalLabel">
                    <i class="fas fa-exclamation-circle"></i> Payment Failed
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="paymentErrorContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    .wallet-card {
        transition: transform 0.2s;
        border: none;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .wallet-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }
    .page-header h1 {
        color: #333;
        margin-bottom: 0;
    }
    .card {
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }
    .progress {
        background-color: #e9ecef;
        position: relative;
        z-index: 1;
    }
    .progress-bar {
        background: linear-gradient(45deg, #28a745, #20c997);
    }
    .table-responsive {
        border-radius: 0.375rem;
    }
    .badge {
        font-size: 0.75em;
    }
    code {
        background-color: #f8f9fa;
        color: #e83e8c;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
    }
    #paymentForm {
        margin: 0;
    }
    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40,167,69,.25);
    }
    .alert {
        margin-bottom: 1rem;
        position: relative;
        z-index: 10;
    }
    
    /* Container positioning */
    .container {
        position: relative;
        z-index: 1;
    }

    /* ========== MODAL Z-INDEX FIXES ========== */
    
    /* Ensure modals appear above all other content */
    .modal {
        z-index: 9999 !important;
    }

    .modal-backdrop {
        z-index: 9998 !important;
    }

    /* Fix for Bootstrap modal positioning */
    .modal.show {
        display: block !important;
        z-index: 9999 !important;
    }

    /* Ensure modal content is properly positioned */
    .modal-dialog {
        z-index: 10000 !important;
        position: relative;
    }

    /* Center modal better */
    .modal-dialog-centered {
        display: flex !important;
        align-items: center !important;
        min-height: calc(100vh - 60px) !important;
    }

    /* Fix for sidebar interference */
    .modal-open {
        padding-right: 0 !important;
    }

    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden !important;
        padding-right: 0 !important;
    }

    /* Sidebar should stay below modals */
    .sidebar,
    .main-navigation,
    nav {
        z-index: 100 !important;
    }

    /* Modal content styling improvements */
    .modal-content {
        border: none;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    .modal-header {
        border-bottom: none;
        padding: 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
    }

    /* Close button styling */
    .modal-header .close {
        padding: 0;
        margin: 0;
        font-size: 1.5rem;
        opacity: 0.8;
    }

    .modal-header .close:hover {
        opacity: 1;
    }

    /* Success modal specific styling */
    #paymentSuccessModal .modal-content {
        border-left: 5px solid #28a745;
    }

    /* Error modal specific styling */
    #paymentErrorModal .modal-content {
        border-left: 5px solid #dc3545;
    }

    /* Animation for modal appearance */
    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out;
        transform: translate(0, -50px);
    }

    .modal.show .modal-dialog {
        transform: none;
    }

    /* Responsive modal adjustments */
    @media (max-width: 576px) {
        .modal-dialog {
            margin: 10px !important;
            max-width: calc(100% - 20px) !important;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Wallet page loaded');
    
    const paymentBtn = document.getElementById('paymentBtn');
    const amountInput = document.getElementById('paymentAmount');
    const descriptionInput = document.getElementById('paymentDescription');
    const alertContainer = document.getElementById('alertContainer');

    // Auto-update balance every 30 seconds
    setInterval(updateBalance, 30000);

    // Payment button click handler
    if (paymentBtn) {
        paymentBtn.addEventListener('click', function(e) {
            e.preventDefault();
            processPayment();
        });
    }

    // Real-time validation for amount input
    if (amountInput) {
        amountInput.addEventListener('input', function() {
            const amount = parseFloat(this.value);
            const maxAmount = parseFloat(this.getAttribute('max'));
            
            if (amount > maxAmount) {
                this.setCustomValidity(`Amount cannot exceed PKR ${maxAmount.toFixed(2)}`);
                this.classList.add('is-invalid');
                const feedback = this.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = `Amount cannot exceed PKR ${maxAmount.toFixed(2)}`;
                }
            } else if (amount <= 0) {
                this.setCustomValidity('Amount must be greater than 0');
                this.classList.add('is-invalid');
                const feedback = this.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = 'Amount must be greater than 0';
                }
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                const feedback = this.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = '';
                }
            }
        });
    }

    // ========== IMPROVED MODAL FUNCTIONS ==========

    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        // Remove any existing backdrops first
        removeBackdrops();

        // Try jQuery first if available
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#' + modalId).modal({
                backdrop: 'static',
                keyboard: true,
                focus: true
            });
            return;
        }

        // Try Bootstrap 5 Modal
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modalInstance = new bootstrap.Modal(modal, {
                backdrop: 'static',
                keyboard: true,
                focus: true
            });
            modalInstance.show();
            return;
        }

        // Manual modal implementation with proper z-index
        modal.style.display = 'block';
        modal.style.zIndex = '9999';
        modal.classList.add('show');
        modal.classList.remove('fade');
        modal.setAttribute('aria-hidden', 'false');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('role', 'dialog');
        
        // Add modal-open class to body
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = '0';
        
        // Create backdrop
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        backdrop.style.zIndex = '9998';
        backdrop.id = `${modalId}-backdrop`;
        document.body.appendChild(backdrop);
        
        // Focus management
        setTimeout(() => {
            modal.focus();
            const firstInput = modal.querySelector('input, button, textarea, select');
            if (firstInput) {
                firstInput.focus();
            }
        }, 100);
    }

    function hideModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        // Try jQuery first if available
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#' + modalId).modal('hide');
            return;
        }

        // Try Bootstrap 5 Modal
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            if (modalInstance) {
                modalInstance.hide();
                return;
            }
        }

        // Manual modal hide
        modal.style.display = 'none';
        modal.classList.remove('show');
        modal.classList.add('fade');
        modal.setAttribute('aria-hidden', 'true');
        modal.removeAttribute('aria-modal');
        
        // Remove modal-open class from body
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        // Remove backdrop
        const backdrop = document.getElementById(`${modalId}-backdrop`);
        if (backdrop) {
            backdrop.remove();
        }
    }

    function removeBackdrops() {
        // Remove any existing modal backdrops
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => backdrop.remove());
        
        // Clean up body classes
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }

    function showPaymentSuccess(data) {
        const content = `
            <div class="text-center">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h4 class="text-success mb-3">Payment Processed Successfully!</h4>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <strong>Amount Paid:</strong><br>
                            <span class="text-success h5">PKR ${parseFloat(data.transaction.amount).toLocaleString('en-PK', {minimumFractionDigits: 2})}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <strong>Remaining Balance:</strong><br>
                            <span class="text-primary h5">PKR ${parseFloat(data.remaining_balance).toLocaleString('en-PK', {minimumFractionDigits: 2})}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-light rounded">
                    <strong>Transaction ID:</strong><br>
                    <code class="h6">${data.transaction.transaction_id}</code>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Transaction completed at ${new Date().toLocaleString()}</small>
                </div>
            </div>
        `;
        
        document.getElementById('paymentSuccessContent').innerHTML = content;
        showModal('paymentSuccessModal');
    }

    function showPaymentError(error) {
        const content = `
            <div class="text-center">
                <i class="fas fa-exclamation-circle fa-4x text-danger mb-3"></i>
                <h4 class="text-danger mb-3">Payment Failed</h4>
                <div class="alert alert-danger" role="alert">
                    <strong>Error:</strong> ${error}
                </div>
                <p class="text-muted">Please try again or contact support if the problem persists.</p>
            </div>
        `;
        
        document.getElementById('paymentErrorContent').innerHTML = content;
        showModal('paymentErrorModal');
    }

    // Enhanced click handler for modal dismissal
    document.addEventListener('click', function(e) {
        // Handle data-dismiss="modal" clicks
        if (e.target.getAttribute('data-dismiss') === 'modal' || e.target.closest('[data-dismiss="modal"]')) {
            const modal = e.target.closest('.modal');
            if (modal) {
                hideModal(modal.id);
            }
        }
        
        // Handle backdrop clicks
        if (e.target.classList.contains('modal') && e.target.classList.contains('show')) {
            hideModal(e.target.id);
        }
    });

    // Handle ESC key for modal dismissal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const visibleModals = document.querySelectorAll('.modal.show');
            visibleModals.forEach(modal => {
                hideModal(modal.id);
            });
        }
    });

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        removeBackdrops();
    });

    // ========== ALERT SYSTEM ==========

    function showAlert(message, type = 'danger') {
        const alertHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        alertContainer.innerHTML = alertHTML;
        
        // Scroll to alert
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            const alert = alertContainer.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 150);
            }
        }, 5000);
    }

    // ========== PAYMENT PROCESSING ==========

    function processPayment() {
        console.log('Processing payment...');
        
        const amount = parseFloat(amountInput.value);
        const description = descriptionInput.value || '';

        // Validation
        if (!amount || amount <= 0) {
            showAlert('Please enter a valid amount greater than 0', 'danger');
            amountInput.focus();
            return false;
        }

        const maxAmount = parseFloat(amountInput.getAttribute('max'));
        if (amount > maxAmount) {
            showAlert(`Amount cannot exceed PKR ${maxAmount.toFixed(2)}`, 'danger');
            amountInput.focus();
            return false;
        }

        // Show loading state
        paymentBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        paymentBtn.disabled = true;

        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                         || document.querySelector('input[name="_token"]')?.value;

        if (!csrfToken) {
            showAlert('Security token not found. Please refresh the page.', 'danger');
            resetButton();
            return false;
        }

        const requestData = {
            amount: amount,
            description: description
        };

        // Make the request
        fetch('{{ route("wallet.payment") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(requestData)
        })
        .then(async response => {
            console.log('Response status:', response.status);
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Server returned non-JSON response');
            }
            
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.error || data.message || `HTTP error! status: ${response.status}`);
            }
            
            return data;
        })
        .then(data => {
            console.log('Payment response:', data);
            
            if (data.success) {
                showPaymentSuccess(data);
                updateWalletDisplay(data);
                document.getElementById('paymentForm').reset();
                if (data.transaction) {
                    addTransactionToTable(data.transaction);
                }
                showAlert('Payment processed successfully!', 'success');
            } else {
                const errorMsg = data.error || data.message || 'Payment failed';
                showPaymentError(errorMsg);
                showAlert(errorMsg, 'danger');
            }
        })
        .catch(error => {
            console.error('Payment error:', error);
            const errorMessage = error.message || 'Network error occurred while processing payment. Please try again.';
            showPaymentError(errorMessage);
            showAlert(errorMessage, 'danger');
        })
        .finally(() => {
            resetButton();
        });

        return false;
    }

    function resetButton() {
        if (paymentBtn) {
            paymentBtn.innerHTML = '<i class="fas fa-credit-card"></i> Pay Now';
            paymentBtn.disabled = false;
        }
    }

    function updateWalletDisplay(data) {
        if (!data.remaining_balance && data.remaining_balance !== 0) return;

        const remainingBalance = parseFloat(data.remaining_balance);
        const spentAmount = parseFloat(data.spent_amount || 0);
        const assignedAmount = parseFloat(data.assigned_amount || 0);

        console.log('Updating wallet display:', { remainingBalance, spentAmount, assignedAmount });

        // Update remaining amount display
        const remainingAmountEl = document.getElementById('remainingAmount');
        if (remainingAmountEl) {
            remainingAmountEl.textContent = `PKR ${remainingBalance.toLocaleString('en-PK', {minimumFractionDigits: 2})}`;
        }

        // Update spent amount display
        const spentAmountEl = document.getElementById('spentAmount');
        if (spentAmountEl) {
            spentAmountEl.textContent = `PKR ${spentAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}`;
        }

        // Update progress bar
        const progressBar = document.getElementById('progressBar');
        if (progressBar && assignedAmount > 0) {
            const percentage = (spentAmount / assignedAmount) * 100;
            progressBar.style.width = `${percentage}%`;
            progressBar.textContent = `${percentage.toFixed(1)}%`;
            progressBar.setAttribute('aria-valuenow', percentage);
        }

        // Update text displays
        const spentText = document.getElementById('spentText');
        if (spentText) {
            spentText.textContent = `Spent: PKR ${spentAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}`;
        }

        const remainingText = document.getElementById('remainingText');
        if (remainingText) {
            remainingText.textContent = `Remaining: PKR ${remainingBalance.toLocaleString('en-PK', {minimumFractionDigits: 2})}`;
        }

        // Update max amount for payment input
        if (amountInput) {
            amountInput.setAttribute('max', remainingBalance);
        }

        // Update available amount text
        const availableAmount = document.getElementById('availableAmount');
        if (availableAmount) {
            availableAmount.textContent = remainingBalance.toLocaleString('en-PK', {minimumFractionDigits: 2});
        }
    }

    function addTransactionToTable(transaction) {
        const tbody = document.querySelector('#transactionsTable tbody');
        if (!tbody) return;

        const row = document.createElement('tr');
        const date = new Date(transaction.created_at);
        const formattedDate = date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        row.innerHTML = `
            <td><code>${transaction.transaction_id}</code></td>
            <td><span class="font-weight-bold text-danger">-PKR ${parseFloat(transaction.amount).toLocaleString('en-PK', {minimumFractionDigits: 2})}</span></td>
            <td><span class="badge badge-danger">Payment</span></td>
            <td>${transaction.description || 'No description'}</td>
            <td><span class="badge badge-success">Success</span></td>
            <td>${formattedDate}</td>
        `;

        tbody.insertBefore(row, tbody.firstChild);
        
        // Add fade-in animation
        row.style.opacity = '0';
        row.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            row.style.transition = 'all 0.3s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, 100);
    }

    function updateBalance() {
        fetch('{{ route("api.wallet.balance") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.balance.is_active) {
                updateWalletDisplay({
                    remaining_balance: data.balance.remaining_amount,
                    spent_amount: data.balance.spent_amount,
                    assigned_amount: data.balance.assigned_amount
                });
            }
        })
        .catch(error => {
            console.error('Error updating balance:', error);
        });
    }

    // Make functions available globally for debugging
    window.processPayment = processPayment;
    window.updateBalance = updateBalance;
    window.showModal = showModal;
    window.hideModal = hideModal;
});

function loadMoreTransactions() {
    const currentRows = document.querySelectorAll('#transactionsTable tbody tr').length;
    
    fetch('{{ route("api.wallet.transactions") }}?limit=' + (currentRows + 20))
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error loading transactions:', error);
    });
}

// Initialize tooltips if Bootstrap is available
$(document).ready(function() {
    if (typeof $().tooltip === 'function') {
        $('[data-toggle="tooltip"]').tooltip();
    }
});
</script>
@endpush
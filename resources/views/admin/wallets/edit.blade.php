@extends('layouts.app')

@section('title', 'Edit Wallet')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Wallet</h3>
                    <a href="{{ route('wallet.index') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Wallets
                    </a>
                </div>
                <div class="card-body">
                    <!-- Current Wallet Info -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Current Wallet Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>User:</strong> {{ $wallet->user->name }}<br>
                                <strong>Email:</strong> {{ $wallet->user->email }}<br>
                                <strong>Role:</strong> {{ ucfirst($wallet->user->role) }}
                            </div>
                            <div class="col-md-6">
                                <strong>Current Assigned:</strong> PKR {{ number_format($wallet->assigned_amount, 2) }}<br>
                                <strong>Spent Amount:</strong> PKR {{ number_format($wallet->spent_amount, 2) }}<br>
                                <strong>Remaining:</strong> PKR {{ number_format($wallet->remaining_amount, 2) }}
                            </div>
                        </div>
                    </div>

                    <form id="updateWalletForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="amount">New Assigned Amount (PKR) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-lg" id="amount" name="amount" 
                                   value="{{ $wallet->assigned_amount }}"
                                   min="0" max="1000000" step="0.01" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Amount Change Preview -->
                        <div id="changePreview" class="alert alert-warning" style="display: none;">
                            <h6>Change Preview:</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Current Amount:</strong><br>
                                    <span class="text-muted">PKR {{ number_format($wallet->assigned_amount, 2) }}</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>New Amount:</strong><br>
                                    <span id="newAmount" class="text-primary"></span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Difference:</strong><br>
                                    <span id="difference"></span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <strong>New Remaining Balance:</strong>
                                    <span id="newRemaining" class="font-weight-bold"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Warning for reducing amount -->
                        <div id="reductionWarning" class="alert alert-danger" style="display: none;">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> You are reducing the wallet amount. Make sure the user has enough remaining balance for this change.
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-success btn-block btn-lg" id="updateBtn">
                                        <i class="fas fa-save"></i> Update Wallet
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('wallet.show', $wallet) }}" class="btn btn-info btn-block btn-lg">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i> Wallet Updated Successfully
                </h5>
            </div>
            <div class="modal-body">
                <div id="successMessage"></div>
            </div>
            <div class="modal-footer">
                <a href="{{ route('wallet.index') }}" class="btn btn-primary">View All Wallets</a>
                <a href="{{ route('wallet.show', $wallet) }}" class="btn btn-info">View Wallet Details</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        border: none;
    }
    .form-control-lg {
        font-size: 1.25rem;
        padding: 0.75rem 1rem;
    }
    .alert {
        border-left: 4px solid;
    }
    .alert-info {
        border-left-color: #17a2b8;
    }
    .alert-warning {
        border-left-color: #ffc107;
    }
    .alert-danger {
        border-left-color: #dc3545;
    }
    .loading {
        pointer-events: none;
        opacity: 0.6;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('updateWalletForm');
    const amountInput = document.getElementById('amount');
    const updateBtn = document.getElementById('updateBtn');
    
    const currentAmount = {{ $wallet->assigned_amount }};
    const spentAmount = {{ $wallet->spent_amount }};
    const remainingAmount = {{ $wallet->remaining_amount }};

    // Amount input change handler
    amountInput.addEventListener('input', function() {
        const newAmount = parseFloat(this.value) || 0;
        updatePreview(newAmount);
    });

    function updatePreview(newAmount) {
        const difference = newAmount - currentAmount;
        const newRemaining = remainingAmount + difference;
        
        // Update preview display
        document.getElementById('newAmount').textContent = 'PKR ' + newAmount.toLocaleString('en-PK', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        const differenceEl = document.getElementById('difference');
        if (difference > 0) {
            differenceEl.textContent = '+PKR ' + difference.toLocaleString('en-PK', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            differenceEl.className = 'text-success font-weight-bold';
        } else if (difference < 0) {
            differenceEl.textContent = 'PKR ' + difference.toLocaleString('en-PK', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            differenceEl.className = 'text-danger font-weight-bold';
        } else {
            differenceEl.textContent = 'No Change';
            differenceEl.className = 'text-muted';
        }
        
        document.getElementById('newRemaining').textContent = 'PKR ' + newRemaining.toLocaleString('en-PK', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        // Show/hide preview and warnings
        document.getElementById('changePreview').style.display = newAmount !== currentAmount ? 'block' : 'none';
        document.getElementById('reductionWarning').style.display = newAmount < currentAmount ? 'block' : 'none';
        
        // Validate that new remaining amount is not negative
        if (newRemaining < 0) {
            amountInput.setCustomValidity('New amount would result in negative remaining balance');
            amountInput.classList.add('is-invalid');
            amountInput.parentNode.querySelector('.invalid-feedback').textContent = 
                'Amount cannot be less than spent amount (PKR ' + spentAmount.toFixed(2) + ')';
        } else {
            amountInput.setCustomValidity('');
            amountInput.classList.remove('is-invalid');
        }
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const newAmount = parseFloat(amountInput.value);
        
        if (newAmount < spentAmount) {
            alert('New amount cannot be less than the already spent amount (PKR ' + spentAmount.toFixed(2) + ')');
            return;
        }
        
        // Show loading state
        updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        updateBtn.disabled = true;
        form.classList.add('loading');

        fetch('{{ route("wallet.update", $wallet) }}', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                amount: newAmount
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                const successHtml = `
                    <div class="text-center">
                        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                        <h4>Wallet Updated Successfully!</h4>
                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Previous Amount:</strong><br>
                                PKR ${currentAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}
                            </div>
                            <div class="col-6">
                                <strong>New Amount:</strong><br>
                                PKR ${parseFloat(data.wallet.assigned_amount).toLocaleString('en-PK', {minimumFractionDigits: 2})}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <strong>New Remaining Balance:</strong><br>
                                PKR ${parseFloat(data.wallet.remaining_amount).toLocaleString('en-PK', {minimumFractionDigits: 2})}
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('successMessage').innerHTML = successHtml;
                $('#successModal').modal('show');
            } else {
                alert('Error: ' + (data.message || 'Something went wrong'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating wallet');
        })
        .finally(() => {
            // Reset button state
            updateBtn.innerHTML = '<i class="fas fa-save"></i> Update Wallet';
            updateBtn.disabled = false;
            form.classList.remove('loading');
        });
    });

    // Initialize preview
    updatePreview(currentAmount);
});
</script>
@endpush
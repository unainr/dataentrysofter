@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-gavel me-2"></i>Review Deposit Request
                        </h4>
                        <a href="{{ route('ledger.request-details', $depositRequest->id) }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to Details
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Request Summary -->
                    <div class="bg-light p-3 rounded mb-4">
                        <h5 class="mb-3"><i class="fas fa-info-circle text-info"></i> Request Summary</h5>
                        <div class="row">
                            <div class="col-sm-6">
                                <strong>Request ID:</strong><br>
                                <span class="text-primary">#{{ str_pad($depositRequest->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="col-sm-6">
                                <strong>Amount:</strong><br>
                                <span class="text-success fw-bold">PKR {{ number_format($depositRequest->requested_amount, 2) }}</span>
                            </div>
                            <div class="col-sm-6 mt-2">
                                <strong>Account:</strong><br>
                                {{ $depositRequest->account_name }}
                            </div>
                            <div class="col-sm-6 mt-2">
                                <strong>Requested By:</strong><br>
                                {{ $depositRequest->user->name ?? 'Unknown User' }}
                            </div>
                            <div class="col-sm-6 mt-2">
                                <strong>Submitted:</strong><br>
                                {{ $depositRequest->created_at->format('M d, Y H:i') }}
                            </div>
                            <div class="col-sm-6 mt-2">
                                <strong>Current Status:</strong><br>
                                <span class="badge bg-warning">{{ ucfirst($depositRequest->status) }}</span>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Error:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <!-- Review Actions -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                    <h5 class="text-success">Approve Request</h5>
                                    <p class="text-muted small">Approve this deposit request and add funds to user's wallet</p>
                                    <button class="btn btn-success" onclick="showReviewForm('approved')">
                                        <i class="fas fa-check me-1"></i>Approve
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-danger h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                                    <h5 class="text-danger">Reject Request</h5>
                                    <p class="text-muted small">Reject this deposit request with a reason</p>
                                    <button class="btn btn-danger" onclick="showReviewForm('rejected')">
                                        <i class="fas fa-times me-1"></i>Reject
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Review Form (Hidden by default) -->
                    <div id="reviewForm" style="display: none;">
                        <hr class="my-4">
                        <form method="POST" action="{{ route('ledger.review.process', $depositRequest->id) }}">
                            @csrf
                            <input type="hidden" id="reviewStatus" name="status">
                            
                            <div class="alert" id="reviewAlert">
                                <i class="fas fa-info-circle me-2"></i>
                                You are about to <span id="reviewAction"></span> this deposit request.
                            </div>
                            
                            <div class="mb-3" id="walletAmountGroup" style="display: none;">
                                <label for="walletAmount" class="form-label">Wallet Amount to Add *</label>
                                <input type="number" class="form-control @error('wallet_amount') is-invalid @enderror" 
                                       id="walletAmount" name="wallet_amount" 
                                       step="0.01" min="0" placeholder="Enter amount to add to wallet"
                                       value="{{ old('wallet_amount', $depositRequest->requested_amount) }}">
                                <small class="text-muted">This amount will be added to the user's wallet if approved.</small>
                                @error('wallet_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="adminNotes" class="form-label">Admin Notes</label>
                                <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                                          id="adminNotes" name="admin_notes" rows="3" 
                                          placeholder="Add any notes about this review...">{{ old('admin_notes') }}</textarea>
                                @error('admin_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" onclick="hideReviewForm()">
                                    <i class="fas fa-times me-1"></i>Cancel
                                </button>
                                <button type="submit" class="btn" id="reviewSubmitBtn">
                                    <i class="fas fa-check me-1"></i>Confirm Review
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <a href="{{ route('ledger.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-list me-1"></i>Back to Ledger
                                </a>
                                
                                <div class="d-flex gap-2 flex-wrap">
                                    @if($depositRequest->deposit_slip)
                                    <a href="{{ route('ledger.slip-image', $depositRequest->id) }}" class="btn btn-outline-info">
                                        <i class="fas fa-image me-1"></i>View Slip
                                    </a>
                                    @endif
                                    
                                    <a href="{{ route('ledger.request-details', $depositRequest->id) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
        padding: 1.5rem;
    }
    
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
        border: 1px solid #e9ecef;
    }
    
    .badge {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    
    .card.border-success {
        border-color: #28a745 !important;
    }
    
    .card.border-danger {
        border-color: #dc3545 !important;
    }
    
    .alert {
        border-radius: 8px;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
</style>
@endpush

@push('scripts')
<script>
function showReviewForm(status) {
    document.getElementById('reviewStatus').value = status;
    document.getElementById('reviewAction').textContent = status;
    
    const reviewAlert = document.getElementById('reviewAlert');
    const walletAmountGroup = document.getElementById('walletAmountGroup');
    const walletAmount = document.getElementById('walletAmount');
    const reviewSubmitBtn = document.getElementById('reviewSubmitBtn');
    
    if (status === 'approved') {
        reviewAlert.className = 'alert alert-success';
        walletAmountGroup.style.display = 'block';
        walletAmount.required = true;
        reviewSubmitBtn.className = 'btn btn-success';
        reviewSubmitBtn.innerHTML = '<i class="fas fa-check me-1"></i>Approve Request';
    } else {
        reviewAlert.className = 'alert alert-danger';
        walletAmountGroup.style.display = 'none';
        walletAmount.required = false;
        reviewSubmitBtn.className = 'btn btn-danger';
        reviewSubmitBtn.innerHTML = '<i class="fas fa-times me-1"></i>Reject Request';
    }
    
    document.getElementById('reviewForm').style.display = 'block';
    document.getElementById('reviewForm').scrollIntoView({ behavior: 'smooth' });
}

function hideReviewForm() {
    document.getElementById('reviewForm').style.display = 'none';
}

// Form validation and submission
document.querySelector('form').addEventListener('submit', function(e) {
    const status = document.getElementById('reviewStatus').value;
    const walletAmount = document.getElementById('walletAmount').value;
    
    if (status === 'approved' && (!walletAmount || walletAmount <= 0)) {
        e.preventDefault();
        alert('Please enter a valid wallet amount for approval.');
        return false;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('reviewSubmitBtn');
    const originalContent = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
    submitBtn.disabled = true;
    
    // The form will now redirect to the success page automatically
    // No need to re-enable button as we're redirecting
});

// Auto-hide success alerts
setTimeout(() => {
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease-out';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);
</script>
@endpush
@endsection
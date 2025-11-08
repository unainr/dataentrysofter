@extends('layouts.app')

@section('title', 'Deposit Request Submitted Successfully')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                        Request Submitted Successfully!
                    </h4>
                </div>
                
                <div class="card-body text-center py-5">
                    <div class="success-animation mb-4">
                        <i class="fas fa-money-bill-wave fa-5x text-success"></i>
                    </div>
                    
                    <h3 class="text-success mb-3">Thank You!</h3>
                    <p class="lead text-muted mb-4">Your deposit request has been submitted successfully and is pending review by an administrator.</p>
                    
                    @if(isset($request))
                    <div class="bg-light p-4 rounded mb-4">
                        <h5 class="mb-3"><i class="fas fa-info-circle text-info"></i> Request Details</h5>
                        <div class="row text-left">
                            <div class="col-sm-6">
                                <strong>Request ID:</strong><br>
                                <span class="text-primary">#{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="col-sm-6">
                                <strong>Status:</strong><br>
                                <span class="badge badge-warning">{{ ucfirst($request->status) }}</span>
                            </div>
                            <div class="col-sm-6 mt-3">
                                <strong>Amount:</strong><br>
                                <span class="text-success fw-bold">PKR {{ number_format($request->requested_amount, 2) }}</span>
                            </div>
                            <div class="col-sm-6 mt-3">
                                <strong>Account:</strong><br>
                                {{ $request->account_name }}
                            </div>
                            <div class="col-sm-6 mt-3">
                                <strong>Submitted:</strong><br>
                                {{ $request->created_at->format('M d, Y H:i') }}
                            </div>
                            <div class="col-sm-6 mt-3">
                                <strong>Processing Time:</strong><br>
                                <span class="text-info">1-2 business days</span>
                            </div>
                            @if($request->description)
                            <div class="col-12 mt-3">
                                <strong>Description:</strong><br>
                                <span class="text-muted">{{ $request->description }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>What's Next?</strong><br>
                        Your request will be reviewed by an administrator. You will be notified once it's processed. You can check the status in the ledger.
                    </div>
                    
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <a href="{{ route('deposit-request.create') }}" class="btn btn-success btn-lg mb-2 mb-sm-0">
                            <i class="fas fa-plus"></i> Submit Another Request
                        </a>
                        <a href="{{ route('ledger.index') }}" class="btn btn-outline-primary btn-lg mb-2 mb-sm-0">
                            <i class="fas fa-book"></i> View Ledger
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-home"></i> Go to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .success-animation {
        animation: bounceIn 1s ease-out;
    }
    
    @keyframes bounceIn {
        0% {
            transform: scale(0.3);
            opacity: 0;
        }
        50% {
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
        padding: 2rem 1.5rem 1rem;
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
        border-radius: 8px;
    }
    
    .gap-3 > * {
        margin: 0.5rem;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
        border: 1px solid #e9ecef;
    }
    
    .badge {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    
    @media (max-width: 576px) {
        .d-flex.flex-column.flex-sm-row > * {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-redirect after 45 seconds if user doesn't interact
    let redirectTimer = setTimeout(function() {
        window.location.href = "{{ route('ledger.index') }}";
    }, 45000);
    
    // Clear timer if user interacts with the page
    document.addEventListener('click', function() {
        clearTimeout(redirectTimer);
    });
    
    document.addEventListener('keydown', function() {
        clearTimeout(redirectTimer);
    });
    
    // Show a subtle notification about auto-redirect
    setTimeout(function() {
        const notification = document.createElement('div');
        notification.className = 'alert alert-info alert-dismissible fade show position-fixed';
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 300px;';
        notification.innerHTML = `
            <small>
                <i class="fas fa-info-circle"></i>
                You'll be redirected to the ledger in 45 seconds.
            </small>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;
        document.body.appendChild(notification);
        
        // Auto-hide notification after 5 seconds
        setTimeout(function() {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }, 40000);
</script>
@endpush
@endsection
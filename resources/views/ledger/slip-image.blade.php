@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-image me-2"></i>Deposit Slip - Request #{{ str_pad($depositRequest->id, 4, '0', STR_PAD_LEFT) }}
                        </h4>
                        <a href="{{ route('ledger.request-details', $depositRequest->id) }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to Details
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Request Summary -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="info-card">
                                <i class="fas fa-money-bill-wave text-success"></i>
                                <div>
                                    <strong>Amount:</strong><br>
                                    <span class="text-success">PKR {{ number_format($depositRequest->requested_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card">
                                <i class="fas fa-university text-info"></i>
                                <div>
                                    <strong>Account:</strong><br>
                                    {{ $depositRequest->account_name }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card">
                                <i class="fas fa-user text-primary"></i>
                                <div>
                                    <strong>Requested By:</strong><br>
                                    {{ $depositRequest->user->name ?? 'Unknown User' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Deposit Slip Image -->
                    <div class="text-center">
                        <h5 class="mb-3">
                            <i class="fas fa-receipt me-2"></i>Deposit Slip Image
                        </h5>
                        
                        @if($depositRequest->deposit_slip)
                        <div class="slip-container">
                            <img src="{{ route('ledger.deposit-slip', $depositRequest->id) }}" 
                                 class="img-fluid slip-image" 
                                 alt="Deposit Slip"
                                 onclick="openFullscreen(this)">
                            <div class="slip-overlay">
                                <button class="btn btn-light btn-sm" onclick="openFullscreen(document.querySelector('.slip-image'))">
                                    <i class="fas fa-expand me-1"></i>View Fullscreen
                                </button>
                                <a href="{{ route('ledger.deposit-slip', $depositRequest->id) }}" 
                                   class="btn btn-primary btn-sm" 
                                   download="deposit-slip-{{ $depositRequest->id }}.jpg">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="fas fa-image fa-4x text-muted mb-3"></i>
                            <h5>No Deposit Slip Available</h5>
                            <p class="text-muted">The deposit slip image is not available for this request.</p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <a href="{{ route('ledger.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-list me-1"></i>Back to Ledger
                                </a>
                                
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('ledger.request-details', $depositRequest->id) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i>View Details
                                    </a>
                                    
                                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                        @if($depositRequest->status === 'pending')
                                        <a href="{{ route('ledger.review', $depositRequest->id) }}" class="btn btn-outline-success">
                                            <i class="fas fa-gavel me-1"></i>Review Request
                                        </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Modal -->
<div class="modal fade" id="fullscreenModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">
                    <i class="fas fa-image me-2"></i>Deposit Slip - Fullscreen View
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center p-0">
                <img id="fullscreenImage" src="" class="img-fluid" alt="Deposit Slip Fullscreen">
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
    
    .info-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
    }
    
    .info-card i {
        font-size: 1.5rem;
        width: 30px;
        text-align: center;
    }
    
    .slip-container {
        position: relative;
        display: inline-block;
        max-width: 100%;
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-align: center;
    }
    
    .slip-image {
        max-width: 100%;
        max-height: 80vh;
        width: auto;
        height: auto;
        border-radius: 10px;
        cursor: pointer;
        transition: transform 0.3s ease;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }
    
    .slip-image:hover {
        transform: scale(1.02);
    }
    
    /* Responsive image handling */
    @media (max-width: 1200px) {
        .slip-image {
            max-height: 70vh;
        }
    }
    
    @media (max-width: 992px) {
        .slip-image {
            max-height: 60vh;
        }
    }
    
    @media (max-width: 768px) {
        .slip-image {
            max-height: 50vh;
            max-width: 95%;
        }
    }
    
    @media (max-width: 576px) {
        .slip-image {
            max-height: 40vh;
            max-width: 90%;
        }
    }
    
    .slip-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .slip-container:hover .slip-overlay {
        opacity: 1;
    }
    
    .empty-state {
        padding: 3rem 2rem;
        text-align: center;
        color: #6c757d;
        background: #f8f9fa;
        border-radius: 10px;
        border: 2px dashed #dee2e6;
    }
    
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
    }
    
    #fullscreenModal .modal-body {
        background: #000;
    }
    
    #fullscreenImage {
        max-height: 90vh;
        max-width: 90vw;
        object-fit: contain;
    }
    
    @media (max-width: 768px) {
        .slip-overlay {
            opacity: 1;
            position: static;
            margin-top: 1rem;
            justify-content: center;
        }
        
        .info-card {
            margin-bottom: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
function openFullscreen(img) {
    document.getElementById('fullscreenImage').src = img.src;
    new bootstrap.Modal(document.getElementById('fullscreenModal')).show();
}

// Keyboard navigation for fullscreen
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = bootstrap.Modal.getInstance(document.getElementById('fullscreenModal'));
        if (modal) {
            modal.hide();
        }
    }
});
</script>
@endpush
@endsection
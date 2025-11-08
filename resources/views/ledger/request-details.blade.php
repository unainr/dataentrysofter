@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Deposit Request Details
                        </h4>
                        <a href="{{ route('ledger.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to Ledger
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Request ID</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <span class="badge bg-primary fs-6">#{{ str_pad($depositRequest->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Status</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <span class="badge 
                                    @if($depositRequest->status === 'pending') bg-warning
                                    @elseif($depositRequest->status === 'approved') bg-success
                                    @else bg-danger @endif
                                    fs-6">
                                    {{ ucfirst($depositRequest->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Requested Amount</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-money-bill-wave me-2 text-success"></i>
                                <span class="text-success fw-bold fs-5">PKR {{ number_format($depositRequest->requested_amount, 2) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Account Name</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-university me-2 text-info"></i>
                                {{ $depositRequest->account_name }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Requested By</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-3">
                                        {{ strtoupper(substr($depositRequest->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $depositRequest->user->name ?? 'Unknown User' }}</div>
                                        <small class="text-muted">{{ $depositRequest->user->email ?? 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Created Date</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-calendar me-2 text-info"></i>
                                <div>
                                    <div class="fw-medium">{{ $depositRequest->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $depositRequest->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                        
                        @if($depositRequest->reviewed_at)
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Reviewed Date</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-calendar-check me-2 text-success"></i>
                                <div>
                                    <div class="fw-medium">{{ $depositRequest->reviewed_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $depositRequest->reviewed_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Reviewed By</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-user-shield me-2 text-primary"></i>
                                {{ $depositRequest->reviewer->name ?? 'N/A' }}
                            </div>
                        </div>
                        @endif
                        
                        @if($depositRequest->description)
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted">Description</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-comment me-2 text-secondary"></i>
                                {{ $depositRequest->description }}
                            </div>
                        </div>
                        @endif
                        
                        @if($depositRequest->admin_notes)
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted">Admin Notes</label>
                            <div class="form-control-plaintext bg-light p-3 rounded border-start border-4 border-info">
                                <i class="fas fa-sticky-note me-2 text-info"></i>
                                {{ $depositRequest->admin_notes }}
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <a href="{{ route('ledger.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Ledger
                                </a>
                                
                                <div class="d-flex gap-2 flex-wrap">
                                    @if($depositRequest->deposit_slip)
                                    <a href="{{ route('ledger.slip-image', $depositRequest->id) }}" class="btn btn-outline-info" target="_blank">
                                        <i class="fas fa-image me-1"></i>View Deposit Slip
                                    </a>
                                    @endif
                                    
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
    
    .form-control-plaintext {
        border: 1px solid #e9ecef;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        min-height: 60px;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .badge {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
    
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
    }
    
    .text-success.fw-bold {
        font-size: 1.25rem;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .border-start.border-4 {
        border-left-width: 4px !important;
    }
</style>
@endpush
@endsection
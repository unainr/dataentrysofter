@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Entry Details
                        </h4>
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Entry ID</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <span class="badge bg-primary fs-6">#{{ $entry->id }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Company</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-building me-2 text-primary"></i>
                                {{ $entry->company->name }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Customer Name</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-user me-2 text-success"></i>
                                {{ $entry->name }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Account Number</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-credit-card me-2 text-info"></i>
                                <code class="text-dark">{{ $entry->account_number }}</code>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Amount</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-dollar-sign me-2 text-success"></i>
                                <span class="text-success fw-bold fs-5">${{ number_format($entry->amount, 2) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Phone Number</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-phone me-2 text-warning"></i>
                                {{ $entry->phone }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Created By</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-user-tie me-2 text-secondary"></i>
                                {{ $entry->creator->name }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Created Date</label>
                            <div class="form-control-plaintext bg-light p-3 rounded">
                                <i class="fas fa-calendar me-2 text-info"></i>
                                <div>
                                    <div class="fw-medium">{{ $entry->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $entry->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                                </a>
                                @if(!auth()->user()->isViewer())
                                <button type="button" class="btn btn-outline-danger" onclick="deleteEntry({{ $entry->id }})">
                                    <i class="fas fa-trash me-1"></i>Delete Entry
                                </button>
                                @endif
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
        min-height: 50px;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .badge {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
    
    code {
        background-color: transparent;
        color: #495057;
        font-size: 1rem;
    }
    
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
    }
    
    .text-success.fw-bold {
        font-size: 1.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
function deleteEntry(entryId) {
    if (confirm('Are you sure you want to delete this entry? This action cannot be undone.')) {
        // Create and submit form
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = `/entries/${entryId}`;
        
        let csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        let methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection
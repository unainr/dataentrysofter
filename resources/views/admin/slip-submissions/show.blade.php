@extends('layouts.app')

@section('title', 'Slip Submission Details')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="page-header">
                    <h1><i class="fas fa-receipt"></i> Slip Submission Details</h1>
                    <p class="text-muted">Review slip submission #{{ $slipSubmission->id }}</p>
                </div>
                <div>
                    <a href="/admin/slip-submissions" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    @if($slipSubmission->status === 'submitted')
                    <a href="/admin/slip-submissions/{{ $slipSubmission->id }}/review" class="btn btn-success">
                        <i class="fas fa-gavel"></i> Review Submission
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Submission Details -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Submission Information
                        <span class="badge {{ $slipSubmission->getStatusBadgeClass() }} ml-2">
                            {{ ucfirst($slipSubmission->status) }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user"></i> User Information</h6>
                            <div class="bg-light p-3 rounded mb-4">
                                <div class="row">
                                    <div class="col-sm-4"><strong>Name:</strong></div>
                                    <div class="col-sm-8">{{ $slipSubmission->user->name }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Email:</strong></div>
                                    <div class="col-sm-8">{{ $slipSubmission->user->email }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Role:</strong></div>
                                    <div class="col-sm-8">
                                        <span class="badge badge-info">{{ ucfirst($slipSubmission->user->role ?? 'User') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6><i class="fas fa-receipt"></i> Submission Details</h6>
                            <div class="bg-light p-3 rounded mb-4">
                                <div class="row">
                                    <div class="col-sm-4"><strong>Account:</strong></div>
                                    <div class="col-sm-8">{{ $slipSubmission->account_name }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Status:</strong></div>
                                    <div class="col-sm-8">
                                        <span class="badge {{ $slipSubmission->getStatusBadgeClass() }}">
                                            {{ ucfirst($slipSubmission->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Submitted:</strong></div>
                                    <div class="col-sm-8">{{ $slipSubmission->created_at->format('M d, Y h:i A') }}</div>
                                </div>
                                @if($slipSubmission->updated_at != $slipSubmission->created_at)
                                <div class="row">
                                    <div class="col-sm-4"><strong>Updated:</strong></div>
                                    <div class="col-sm-8">{{ $slipSubmission->updated_at->format('M d, Y h:i A') }}</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($slipSubmission->description)
                    <div class="mb-4">
                        <h6><i class="fas fa-comment"></i> Description</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $slipSubmission->description }}
                        </div>
                    </div>
                    @endif

                    @if($slipSubmission->admin_notes)
                    <div class="mb-4">
                        <h6><i class="fas fa-sticky-note"></i> Admin Notes</h6>
                        <div class="bg-warning bg-opacity-10 border border-warning p-3 rounded">
                            {{ $slipSubmission->admin_notes }}
                        </div>
                    </div>
                    @endif

                    @if($slipSubmission->reviewer)
                    <div class="mb-4">
                        <h6><i class="fas fa-user-shield"></i> Review Information</h6>
                        <div class="bg-success bg-opacity-10 border border-success p-3 rounded">
                            <div class="row">
                                <div class="col-sm-3"><strong>Reviewed by:</strong></div>
                                <div class="col-sm-9">{{ $slipSubmission->reviewer->name }}</div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3"><strong>Review Date:</strong></div>
                                <div class="col-sm-9">{{ $slipSubmission->reviewed_at ? $slipSubmission->reviewed_at->format('M d, Y h:i A') : 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Slip Image -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-image"></i> Slip Image</h5>
                </div>
                <div class="card-body text-center">
                    @if($slipSubmission->slip_image)
                    <div class="mb-3">
                        <img src="/admin/slip-submissions/{{ $slipSubmission->id }}/image" 
                             alt="Slip Image" 
                             class="img-fluid rounded border"
                             style="max-height: 400px; cursor: pointer;"
                             onclick="window.open('/admin/slip-submissions/{{ $slipSubmission->id }}/image', '_blank')">
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="/admin/slip-submissions/{{ $slipSubmission->id }}/image" 
                           target="_blank" 
                           class="btn btn-primary">
                            <i class="fas fa-external-link-alt"></i> View Full Size
                        </a>
                        <a href="/admin/slip-submissions/{{ $slipSubmission->id }}/image" 
                           download="slip-{{ $slipSubmission->id }}.jpg" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-image fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No Image Available</h5>
                        <p class="text-muted">No slip image was uploaded with this submission.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($slipSubmission->status === 'submitted')
                        <a href="/admin/slip-submissions/{{ $slipSubmission->id }}/review" class="btn btn-success">
                            <i class="fas fa-gavel"></i> Review Submission
                        </a>
                        @endif
                        
                        <a href="/admin/slip-submissions" class="btn btn-outline-secondary">
                            <i class="fas fa-list"></i> Back to All Submissions
                        </a>
                        
                        @if($slipSubmission->slip_image)
                        <a href="/admin/slip-submissions/{{ $slipSubmission->id }}/image" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-image"></i> View Slip Image
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    .bg-opacity-10 {
        background-color: rgba(var(--bs-warning-rgb), 0.1) !important;
    }
    
    .page-header h1 {
        color: #333;
        margin-bottom: 0.25rem;
    }
    
    .row > div {
        margin-bottom: 0.5rem;
    }
    
    img {
        transition: transform 0.2s;
    }
    
    img:hover {
        transform: scale(1.02);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Admin slip submission details page loaded');
    
    // Add click handler for image zoom
    const slipImage = document.querySelector('img[alt="Slip Image"]');
    if (slipImage) {
        slipImage.addEventListener('click', function() {
            window.open(this.src, '_blank');
        });
    }
});
</script>
@endpush
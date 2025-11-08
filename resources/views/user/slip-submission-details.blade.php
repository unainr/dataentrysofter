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
                    <p class="text-muted">View details for submission #{{ $submission->id }}</p>
                </div>
                <div>
                    <a href="/my-slip-submissions" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to My Submissions
                    </a>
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
                        <span class="badge {{ $submission->getStatusBadgeClass() }} ml-2">
                            {{ ucfirst($submission->status) }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-receipt"></i> Basic Information</h6>
                            <div class="bg-light p-3 rounded mb-4">
                                <div class="row">
                                    <div class="col-sm-4"><strong>Submission ID:</strong></div>
                                    <div class="col-sm-8">#{{ $submission->id }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Account:</strong></div>
                                    <div class="col-sm-8">{{ $submission->account_name }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Status:</strong></div>
                                    <div class="col-sm-8">
                                        <span class="badge {{ $submission->getStatusBadgeClass() }}">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Submitted:</strong></div>
                                    <div class="col-sm-8">{{ $submission->created_at->format('M d, Y h:i A') }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6><i class="fas fa-clock"></i> Review Status</h6>
                            <div class="bg-light p-3 rounded mb-4">
                                @if($submission->reviewed_at)
                                <div class="row">
                                    <div class="col-sm-4"><strong>Reviewed:</strong></div>
                                    <div class="col-sm-8">{{ $submission->reviewed_at->format('M d, Y h:i A') }}</div>
                                </div>
                                @if($submission->reviewer)
                                <div class="row">
                                    <div class="col-sm-4"><strong>Reviewed by:</strong></div>
                                    <div class="col-sm-8">{{ $submission->reviewer->name }}</div>
                                </div>
                                @endif
                                @else
                                <div class="text-center py-2">
                                    <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                    <p class="text-muted mb-0">This submission is pending review by an administrator.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($submission->description)
                    <div class="mb-4">
                        <h6><i class="fas fa-comment"></i> Description</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $submission->description }}
                        </div>
                    </div>
                    @endif

                    @if($submission->admin_notes)
                    <div class="mb-4">
                        <h6><i class="fas fa-sticky-note"></i> Admin Notes</h6>
                        <div class="bg-warning bg-opacity-10 border border-warning p-3 rounded">
                            <i class="fas fa-info-circle text-warning"></i>
                            <strong>Administrator's Notes:</strong><br>
                            {{ $submission->admin_notes }}
                        </div>
                    </div>
                    @endif

                    <!-- Timeline -->
                    <div class="mb-4">
                        <h6><i class="fas fa-history"></i> Submission Timeline</h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Submission Created</h6>
                                    <p class="timeline-text">{{ $submission->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                            
                            @if($submission->reviewed_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Reviewed by Admin</h6>
                                    <p class="timeline-text">{{ $submission->reviewed_at->format('M d, Y h:i A') }}</p>
                                    @if($submission->reviewer)
                                    <small class="text-muted">Reviewed by: {{ $submission->reviewer->name }}</small>
                                    @endif
                                </div>
                            </div>
                            @else
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Pending Review</h6>
                                    <p class="timeline-text">Waiting for administrator review</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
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
                    @if($submission->slip_image)
                    <div class="mb-3">
                        <img src="/user/slip-submissions/{{ $submission->id }}/image" 
                             alt="Slip Image" 
                             class="img-fluid rounded border"
                             style="max-height: 400px; cursor: pointer;"
                             onclick="window.open('/user/slip-submissions/{{ $submission->id }}/image', '_blank')">
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="/user/slip-submissions/{{ $submission->id }}/image" 
                           target="_blank" 
                           class="btn btn-primary">
                            <i class="fas fa-external-link-alt"></i> View Full Size
                        </a>
                        <a href="/user/slip-submissions/{{ $submission->id }}/image" 
                           download="my-slip-{{ $submission->id }}.jpg" 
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
                        <a href="/my-slip-submissions" class="btn btn-outline-secondary">
                            <i class="fas fa-list"></i> Back to My Submissions
                        </a>
                        
                        <a href="{{ route('slip-submission.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Submit New Slip
                        </a>
                        
                        @if($submission->slip_image)
                        <a href="/user/slip-submissions/{{ $submission->id }}/image" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-image"></i> View Slip Image
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Status Information</h5>
                </div>
                <div class="card-body">
                    @if($submission->status === 'submitted')
                    <div class="alert alert-info">
                        <i class="fas fa-clock"></i>
                        <strong>Pending Review</strong><br>
                        Your submission is waiting for administrator review. You will be notified once it's processed.
                    </div>
                    @elseif($submission->status === 'reviewed')
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <strong>Reviewed</strong><br>
                        Your submission has been reviewed by an administrator.
                        @if($submission->admin_notes)
                        Please check the admin notes above for any additional information.
                        @endif
                    </div>
                    @endif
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
    
    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -23px;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #dee2e6;
    }
    
    .timeline-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .timeline-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('User slip submission details page loaded');
    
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
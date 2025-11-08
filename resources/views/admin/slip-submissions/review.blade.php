@extends('layouts.app')

@section('title', 'Review Slip Submission')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="page-header">
                    <h1><i class="fas fa-gavel"></i> Review Slip Submission</h1>
                    <p class="text-muted">Review and process submission #{{ $slipSubmission->id }}</p>
                </div>
                <div>
                    <a href="/admin/slip-submissions/{{ $slipSubmission->id }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($slipSubmission->status !== 'submitted')
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> This submission has already been reviewed and marked as {{ ucfirst($slipSubmission->status) }}.
                You can still update the admin notes if needed.
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Review Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-check"></i> Review Submission
                        <span class="badge {{ $slipSubmission->getStatusBadgeClass() }} ml-2">
                            {{ ucfirst($slipSubmission->status) }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Submission Summary -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user"></i> User Information</h6>
                            <div class="bg-light p-3 rounded">
                                <strong>Name:</strong> {{ $slipSubmission->user->name }}<br>
                                <strong>Email:</strong> {{ $slipSubmission->user->email }}<br>
                                <strong>Role:</strong> <span class="badge badge-info">{{ ucfirst($slipSubmission->user->role ?? 'User') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-receipt"></i> Submission Details</h6>
                            <div class="bg-light p-3 rounded">
                                <strong>Account:</strong> {{ $slipSubmission->account_name }}<br>
                                <strong>Submitted:</strong> {{ $slipSubmission->created_at->format('M d, Y h:i A') }}<br>
                                <strong>Status:</strong> <span class="badge {{ $slipSubmission->getStatusBadgeClass() }}">{{ ucfirst($slipSubmission->status) }}</span>
                            </div>
                        </div>
                    </div>

                    @if($slipSubmission->description)
                    <div class="mb-4">
                        <h6><i class="fas fa-comment"></i> User Description</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $slipSubmission->description }}
                        </div>
                    </div>
                    @endif

                    <!-- Review Form -->
                    <div id="alertContainer"></div>
                    
                    <form id="reviewForm">
                        @csrf
                        <input type="hidden" name="submission_id" value="{{ $slipSubmission->id }}">
                        
                        <div class="form-group">
                            <label for="admin_notes"><i class="fas fa-sticky-note"></i> Admin Notes</label>
                            <textarea class="form-control" 
                                      id="admin_notes" 
                                      name="admin_notes" 
                                      rows="4" 
                                      placeholder="Add notes for the user and internal records (optional)..."
                                      maxlength="1000">{{ $slipSubmission->admin_notes }}</textarea>
                            <small class="form-text text-muted">
                                <span id="charCount">{{ strlen($slipSubmission->admin_notes ?? '') }}</span>/1000 characters
                            </small>
                        </div>

                        <div class="form-group mb-0">
                            @if($slipSubmission->status === 'submitted')
                            <button type="submit" class="btn btn-success btn-lg" id="reviewBtn">
                                <i class="fas fa-check"></i> Mark as Reviewed
                            </button>
                            @else
                            <button type="submit" class="btn btn-primary btn-lg" id="updateBtn">
                                <i class="fas fa-save"></i> Update Notes
                            </button>
                            @endif
                            
                            <a href="/admin/slip-submissions/{{ $slipSubmission->id }}" class="btn btn-outline-secondary btn-lg ml-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            @if($slipSubmission->reviewer)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Review History</h5>
                </div>
                <div class="card-body">
                    <div class="bg-success bg-opacity-10 border border-success p-3 rounded">
                        <div class="row">
                            <div class="col-sm-3"><strong>Reviewed by:</strong></div>
                            <div class="col-sm-9">{{ $slipSubmission->reviewer->name }}</div>
                        </div>
                        <div class="row">
                            <div class="col-sm-3"><strong>Review Date:</strong></div>
                            <div class="col-sm-9">{{ $slipSubmission->reviewed_at ? $slipSubmission->reviewed_at->format('M d, Y h:i A') : 'N/A' }}</div>
                        </div>
                        @if($slipSubmission->admin_notes)
                        <div class="row">
                            <div class="col-sm-3"><strong>Previous Notes:</strong></div>
                            <div class="col-sm-9">{{ $slipSubmission->admin_notes }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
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
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-external-link-alt"></i> Full Size
                        </a>
                        <a href="/admin/slip-submissions/{{ $slipSubmission->id }}/image" 
                           download="slip-{{ $slipSubmission->id }}.jpg" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No Image Available</h6>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Review Guidelines -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Review Guidelines</h5>
                </div>
                <div class="card-body">
                    <h6><i class="fas fa-check-circle text-success"></i> What to Check:</h6>
                    <ul class="small">
                        <li>Image quality and readability</li>
                        <li>Account name matches selection</li>
                        <li>Slip appears authentic</li>
                        <li>All required information visible</li>
                    </ul>
                    
                    <hr>
                    
                    <h6><i class="fas fa-sticky-note text-warning"></i> Admin Notes:</h6>
                    <ul class="small">
                        <li>Add notes for user feedback</li>
                        <li>Document any issues found</li>
                        <li>Include next steps if needed</li>
                        <li>Notes are visible to the user</li>
                    </ul>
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
        background-color: rgba(var(--bs-success-rgb), 0.1) !important;
    }
    
    .page-header h1 {
        color: #333;
        margin-bottom: 0.25rem;
    }
    
    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40,167,69,.25);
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
    const form = document.getElementById('reviewForm');
    const adminNotesTextarea = document.getElementById('admin_notes');
    const charCount = document.getElementById('charCount');
    const alertContainer = document.getElementById('alertContainer');
    const reviewBtn = document.getElementById('reviewBtn');
    const updateBtn = document.getElementById('updateBtn');

    // Character counter
    if (adminNotesTextarea && charCount) {
        adminNotesTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitReview();
        });
    }

    function showAlert(message, type = 'info') {
        const alertHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'}"></i>
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `;
        alertContainer.innerHTML = alertHTML;
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function submitReview() {
        // Clear previous alerts
        alertContainer.innerHTML = '';

        // Prepare form data
        const formData = new FormData(form);
        
        // Show loading state
        const btn = reviewBtn || updateBtn;
        const originalBtnText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        btn.disabled = true;
        
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            showAlert('CSRF token not found. Please refresh the page and try again.', 'danger');
            resetButton(originalBtnText);
            return;
        }

        fetch('/admin/slip-submissions/{{ $slipSubmission->id }}/review', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            return response.text().then(text => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
                }
                
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error('Invalid JSON response: ' + text);
                }
            });
        })
        .then(data => {
            if (data.success) {
                showAlert(data.message || 'Submission reviewed successfully!', 'success');
                
                // Redirect after a short delay
                setTimeout(() => {
                    window.location.href = '/admin/slip-submissions/{{ $slipSubmission->id }}';
                }, 2000);
            } else {
                showAlert(data.error || data.message || 'Failed to process review. Please try again.', 'danger');
            }
        })
        .catch(error => {
            console.error('Request failed:', error);
            
            if (error.message.includes('Failed to fetch')) {
                showAlert('Network error. Please check your internet connection and try again.', 'danger');
            } else if (error.message.includes('CSRF')) {
                showAlert('Security token expired. Please refresh the page and try again.', 'danger');
            } else if (error.message.includes('HTTP error')) {
                showAlert('Server error: ' + error.message, 'danger');
            } else {
                showAlert('An unexpected error occurred: ' + error.message, 'danger');
            }
        })
        .finally(() => {
            resetButton(originalBtnText);
        });
    }

    function resetButton(originalText) {
        const btn = reviewBtn || updateBtn;
        btn.innerHTML = originalText;
        btn.disabled = false;
    }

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
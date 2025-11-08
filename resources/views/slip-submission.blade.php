@extends('layouts.app')

@section('title', 'Submit Slip')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-receipt"></i> Submit Slip</h1>
                <p class="text-muted">Submit your deposit slip for record keeping</p>
            </div>
        </div>
    </div>

    <!-- Slip Submission Form -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-upload"></i> Submit Slip</h5>
                </div>
                <div class="card-body">
                    <div id="alertContainer"></div>
                    
                    <form id="slipForm" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="accountName" class="required">Account Name</label>
                                    <select class="form-control" id="accountName" name="account_name" required>
                                        <option value="">Select Account</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account }}">{{ $account }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description (Optional)</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="3" maxlength="500" 
                                      placeholder="Add any additional notes about your slip..."></textarea>
                            <small class="form-text text-muted">
                                <span id="charCount">0</span>/500 characters
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="slipImage" class="required">Slip Image</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="slipImage" name="slip_image" 
                                       accept="image/*" required>
                                <label class="custom-file-label" for="slipImage">Choose slip image...</label>
                            </div>
                            <small class="form-text text-muted">
                                Upload clear image of your slip (JPG, PNG, GIF). Max size: 5MB
                            </small>
                            <div class="invalid-feedback"></div>
                            
                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <div class="border rounded p-2">
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid" style="max-height: 200px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="removeImage">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                <i class="fas fa-paper-plane"></i> Submit Slip
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg ml-2">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Instructions</h5>
                </div>
                <div class="card-body">
                    <h6><i class="fas fa-receipt text-primary"></i> How to Submit:</h6>
                    <ol class="small">
                        <li>Select the account name</li>
                        <li>Take a clear photo of your slip</li>
                        <li>Upload the slip image</li>
                        <li>Add description if needed</li>
                        <li>Submit for record keeping</li>
                    </ol>
                    
                    <hr>
                    
                    <h6><i class="fas fa-exclamation-triangle text-warning"></i> Important Notes:</h6>
                    <ul class="small">
                        <li>Multiple submissions allowed</li>
                        <li>Clear, readable slip required</li>
                        <li>No amount restrictions</li>
                        <li>For record keeping purposes</li>
                        <li>Admin will review submissions</li>
                    </ul>

                    <hr>
                    
                    <h6><i class="fas fa-university text-info"></i> Supported Accounts:</h6>
                    <div class="small text-muted">
                        All major Pakistani banks and cash receivers.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submission History -->
    @if($recentSubmissions->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Recent Submissions</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Account</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentSubmissions as $submission)
                                <tr>
                                    <td>{{ $submission->created_at->format('M d, Y') }}</td>
                                    <td>{{ $submission->account_name }}</td>
                                    <td>
                                        <span class="badge {{ $submission->getStatusBadgeClass() }}">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($submission->admin_notes)
                                            <small class="text-muted">{{ Str::limit($submission->admin_notes, 50) }}</small>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal removed - now using separate success page -->

@endsection

@push('styles')
<style>
    .required:after {
        content: " *";
        color: #e74c3c;
    }
    
    .custom-file-input:focus ~ .custom-file-label {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40,167,69,.25);
    }
    
    .card {
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40,167,69,.25);
    }
    
    #imagePreview img {
        border-radius: 0.375rem;
    }
    
    .table th {
        border-top: none;
    }
    
    .page-header h1 {
        color: #333;
        margin-bottom: 0.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('slipForm');
    const submitBtn = document.getElementById('submitBtn');
    const fileInput = document.getElementById('slipImage');
    const fileLabel = document.querySelector('.custom-file-label');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeImageBtn = document.getElementById('removeImage');
    const descriptionTextarea = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const alertContainer = document.getElementById('alertContainer');

    // Character counter
    if (descriptionTextarea && charCount) {
        descriptionTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // File input handling
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Update label
                fileLabel.textContent = file.name;
                
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    showAlert('Please select an image file (JPG, PNG, GIF).', 'danger');
                    this.value = '';
                    fileLabel.textContent = 'Choose slip image...';
                    return;
                }
                
                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showAlert('File size must be less than 5MB.', 'danger');
                    this.value = '';
                    fileLabel.textContent = 'Choose slip image...';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.onerror = function() {
                    showAlert('Failed to read file. Please try again.', 'danger');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Remove image
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function() {
            fileInput.value = '';
            fileLabel.textContent = 'Choose slip image...';
            imagePreview.style.display = 'none';
            clearFieldError(fileInput);
        });
    }

    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitSlip();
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

    function clearFieldError(element) {
        element.classList.remove('is-invalid');
        const feedback = element.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.textContent = '';
        }
    }

    function showFieldError(element, message) {
        element.classList.add('is-invalid');
        let feedback = element.parentNode.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            element.parentNode.appendChild(feedback);
        }
        feedback.textContent = message;
    }

    function validateForm() {
        let isValid = true;
        const requiredFields = [
            { name: 'account_name', message: 'Please select an account.' },
            { name: 'slip_image', message: 'Slip image is required.' }
        ];
        
        // Clear previous errors
        requiredFields.forEach(field => {
            const element = form.querySelector(`[name="${field.name}"]`);
            clearFieldError(element);
        });

        // Validate each required field
        requiredFields.forEach(field => {
            const element = form.querySelector(`[name="${field.name}"]`);
            if (!element.value || element.value.trim() === '') {
                showFieldError(element, field.message);
                isValid = false;
            }
        });

        // Additional validation for file
        const fileField = form.querySelector('[name="slip_image"]');
        if (fileField.files.length > 0) {
            const file = fileField.files[0];
            if (!file.type.startsWith('image/')) {
                showFieldError(fileField, 'Please select an image file.');
                isValid = false;
            } else if (file.size > 5 * 1024 * 1024) {
                showFieldError(fileField, 'File size must be less than 5MB.');
                isValid = false;
            }
        }

        return isValid;
    }

    function submitSlip() {
        // Clear previous alerts
        alertContainer.innerHTML = '';

        // Validate form
        if (!validateForm()) {
            showAlert('Please fix the errors below and try again.', 'danger');
            return;
        }

        // Prepare form data
        const formData = new FormData(form);
        
        // Show loading state
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        submitBtn.disabled = true;
        
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            showAlert('CSRF token not found. Please refresh the page and try again.', 'danger');
            resetButton(originalBtnText);
            return;
        }

        fetch('/slip-submissions', {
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
                // Check if we have a redirect URL (for new page approach)
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                    return;
                }
                
                // If no redirect URL, show alert and reload page
                showAlert('Slip submitted successfully! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                // Handle validation errors
                if (data.errors) {
                    Object.keys(data.errors).forEach(fieldName => {
                        const field = form.querySelector(`[name="${fieldName}"]`);
                        if (field) {
                            showFieldError(field, data.errors[fieldName][0]);
                        }
                    });
                    showAlert('Please fix the validation errors below.', 'danger');
                } else {
                    showAlert(data.error || data.message || 'Failed to submit slip. Please try again.', 'danger');
                }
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
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});
</script>
@endpush
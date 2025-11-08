@extends('layouts.app')

@section('title', 'Request Wallet Top-up')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-plus-circle"></i> Request Wallet Top-up</h1>
                <p class="text-muted">Submit a deposit request to add more funds to your wallet</p>
            </div>
        </div>
    </div>

    <!-- Current Wallet Status -->
    @if($wallet && $wallet->is_active)
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-wallet fa-2x mb-2"></i>
                    <h4>PKR {{ number_format($wallet->remaining_amount, 2) }}</h4>
                    <small>Current Balance</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                    <h4>PKR {{ number_format($wallet->assigned_amount, 2) }}</h4>
                    <small>Total Assigned</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-credit-card fa-2x mb-2"></i>
                    <h4>PKR {{ number_format($wallet->spent_amount, 2) }}</h4>
                    <small>Total Spent</small>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Alert for pending request -->
    @if($hasPendingRequest)
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-warning" role="alert">
                <i class="fas fa-clock"></i>
                <strong>Pending Request:</strong> You already have a pending deposit request. Please wait for it to be reviewed before submitting a new one.
            </div>
        </div>
    </div>
    @endif

    <!-- Request Type Selection -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Choose Request Type</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-primary h-100" id="depositRequestCard" style="cursor: pointer;">
                                <div class="card-body text-center">
                                    <i class="fas fa-money-bill-wave fa-3x text-primary mb-3"></i>
                                    <h5>Deposit Request</h5>
                                    <p class="text-muted">Request wallet top-up with amount and slip</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="requestType" id="depositRequestType" value="deposit" checked>
                                        <label class="form-check-label" for="depositRequestType">
                                            Select Deposit Request
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="card border-info h-100" id="slipSubmissionCard" style="cursor: pointer;">
                                <div class="card-body text-center">
                                    <i class="fas fa-receipt fa-3x text-info mb-3"></i>
                                    <h5>Slip Submission</h5>
                                    <p class="text-muted">Submit slip only for record keeping</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="requestType" id="slipSubmissionType" value="slip">
                                        <label class="form-check-label" for="slipSubmissionType">
                                            Select Slip Submission
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deposit Request Form -->
    <div class="row mb-4" id="depositRequestSection">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-upload"></i> Submit Deposit Request</h5>
                </div>
                <div class="card-body">
                    <div id="alertContainer"></div>
                    
                    <form id="depositForm" enctype="multipart/form-data" {{ $hasPendingRequest ? 'style=pointer-events:none;opacity:0.6;' : '' }}>
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="requestedAmount" class="required">Requested Amount (PKR)</label>
                                    <input type="number" class="form-control" id="requestedAmount" name="requested_amount"
                                           min="100" max="1000000" step="0.01" 
                                           placeholder="Enter amount (Min: 100, Max: 1,000,000)" 
                                           {{ $hasPendingRequest ? 'disabled' : 'required' }}>
                                    <small class="form-text text-muted">Minimum amount: PKR 100</small>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="accountName" class="required">Account Name</label>
                                    <select class="form-control" id="accountName" name="account_name" {{ $hasPendingRequest ? 'disabled' : 'required' }}>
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
                                      placeholder="Add any additional notes about your deposit..."
                                      {{ $hasPendingRequest ? 'disabled' : '' }}></textarea>
                            <small class="form-text text-muted">
                                <span id="charCount">0</span>/500 characters
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="depositSlip" class="required">Deposit Slip</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="depositSlip" name="deposit_slip" 
                                       accept="image/*" {{ $hasPendingRequest ? 'disabled' : 'required' }}>
                                <label class="custom-file-label" for="depositSlip">Choose deposit slip image...</label>
                            </div>
                            <small class="form-text text-muted">
                                Upload clear image of your bank deposit slip (JPG, PNG, GIF). Max size: 5MB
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

                        @if(!$hasPendingRequest)
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                <i class="fas fa-paper-plane"></i> Submit Request
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg ml-2">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <!-- <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Instructions</h5>
                </div>
                <div class="card-body">
                    <h6><i class="fas fa-money-check-alt text-primary"></i> How to Submit:</h6>
                    <ol class="small">
                        <li>Make a deposit to our company bank account</li>
                        <li>Take a clear photo of your deposit slip</li>
                        <li>Fill out this form with deposit details</li>
                        <li>Upload the deposit slip image</li>
                        <li>Submit and wait for admin approval</li>
                    </ol>
                    
                    <hr>
                    
                    <h6><i class="fas fa-exclamation-triangle text-warning"></i> Important Notes:</h6>
                    <ul class="small">
                        <li>Only one pending request allowed at a time</li>
                        <li>Minimum deposit amount: PKR 100</li>
                        <li>Clear, readable deposit slip required</li>
                        <li>Processing time: 1-2 business days</li>
                        <li>Contact admin for urgent requests</li>
                    </ul>

                    <hr>
                    
                    <h6><i class="fas fa-university text-info"></i> Supported Banks:</h6>
                    <div class="small text-muted">
                        All major Pakistani banks including HBL, UBL, NBP, MCB, ABL, and more.
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Slip Submission Form -->
    <!-- <div class="row mb-4" id="slipSubmissionSection" style="display: none;">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> Submit Slip</h5>
                </div>
                <div class="card-body">
                    <div id="slipAlertContainer"></div>
                    
                    <form id="slipForm" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="slipAccountName" class="required">Account Name</label>
                                    <select class="form-control" id="slipAccountName" name="account_name" required>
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
                            <label for="slipDescription">Description (Optional)</label>
                            <textarea class="form-control" id="slipDescription" name="description" 
                                      rows="3" maxlength="500" 
                                      placeholder="Add any additional notes about your slip..."></textarea>
                            <small class="form-text text-muted">
                                <span id="slipCharCount">0</span>/500 characters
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
                            
                            <div id="slipImagePreview" class="mt-3" style="display: none;">
                                <div class="border rounded p-2">
                                    <img id="slipPreviewImg" src="" alt="Preview" class="img-fluid" style="max-height: 200px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="removeSlipImage">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-info btn-lg" id="slipSubmitBtn">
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

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Instructions</h5>
                </div>
                <div class="card-body">
                    <h6><i class="fas fa-receipt text-info"></i> How to Submit:</h6>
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
    </div> -->

    <!-- Request History -->
    @if($recentRequests->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Recent Requests</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Account</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRequests as $request)
                                <tr>
                                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                                    <td>PKR {{ number_format($request->requested_amount, 2) }}</td>
                                    <td>{{ $request->account_name }}</td>
                                    <td>
                                        <span class="badge {{ $request->getStatusBadgeClass() }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($request->admin_notes)
                                            <small class="text-muted">{{ Str::limit($request->admin_notes, 50) }}</small>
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
    const form = document.getElementById('depositForm');
    const submitBtn = document.getElementById('submitBtn');
    const fileInput = document.getElementById('depositSlip');
    const fileLabel = document.querySelector('.custom-file-label');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeImageBtn = document.getElementById('removeImage');
    const descriptionTextarea = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const alertContainer = document.getElementById('alertContainer');
    
    // Pass PHP variable to JavaScript
    const hasPendingRequest = {{ $hasPendingRequest ? 'true' : 'false' }};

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
                    fileLabel.textContent = 'Choose deposit slip image...';
                    return;
                }
                
                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showAlert('File size must be less than 5MB.', 'danger');
                    this.value = '';
                    fileLabel.textContent = 'Choose deposit slip image...';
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
            fileLabel.textContent = 'Choose deposit slip image...';
            imagePreview.style.display = 'none';
            clearFieldError(fileInput);
        });
    }

    // Form submission - FIXED: Check if form exists and not pending
    if (form && !hasPendingRequest) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default form submission
            console.log('Form submitted via AJAX'); // Debug log
            submitRequest();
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
            // Create feedback element if it doesn't exist
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            element.parentNode.appendChild(feedback);
        }
        feedback.textContent = message;
    }

    function validateForm() {
        let isValid = true;
        const requiredFields = [
            { name: 'requested_amount', message: 'Requested amount is required.' },
            { name: 'account_name', message: 'Please select an account.' },
            { name: 'deposit_slip', message: 'Deposit slip image is required.' }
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

        // Additional validation for amount
        const amountField = form.querySelector('[name="requested_amount"]');
        const amount = parseFloat(amountField.value);
        if (amountField.value && (amount < 100 || amount > 1000000)) {
            showFieldError(amountField, 'Amount must be between PKR 100 and PKR 1,000,000.');
            isValid = false;
        }

        // Additional validation for file
        const fileField = form.querySelector('[name="deposit_slip"]');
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

    function submitRequest() {
        console.log('submitRequest function called'); // Debug log
        
        // Clear previous alerts
        alertContainer.innerHTML = '';

        // Validate form
        if (!validateForm()) {
            showAlert('Please fix the errors below and try again.', 'danger');
            return;
        }

        // Prepare form data
        const formData = new FormData(form);
        
        // Debug: Log form data
        console.log('Form data contents:');
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }
        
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

        console.log('CSRF Token:', csrfToken.getAttribute('content')); // Debug log
        console.log('Making AJAX request to /deposit-requests'); // Debug log

        fetch('/deposit-requests', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest' // Important for Laravel to recognize AJAX
            },
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status); // Debug log
            console.log('Response headers:', response.headers); // Debug log
            
            // Try to get response text first
            return response.text().then(text => {
                console.log('Raw response:', text); // Debug log
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
                }
                
                // Try to parse as JSON
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Failed to parse JSON:', e);
                    throw new Error('Invalid JSON response: ' + text);
                }
            });
        })
        .then(data => {
            console.log('Parsed response data:', data); // Debug log
            if (data.success) {
                // Check if we have a redirect URL (for new page approach)
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                    return;
                }
                
                // If no redirect URL, show alert and reload page
                showAlert('Request submitted successfully! Redirecting...', 'success');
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
                    showAlert(data.error || data.message || 'Failed to submit request. Please try again.', 'danger');
                }
            }
        })
        .catch(error => {
            console.error('Request failed:', error);
            console.error('Error stack:', error.stack);
            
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

    // Add real-time validation
    const amountField = document.getElementById('requestedAmount');
    if (amountField) {
        amountField.addEventListener('blur', function() {
            const amount = parseFloat(this.value);
            if (this.value && (amount < 100 || amount > 1000000)) {
                showFieldError(this, 'Amount must be between PKR 100 and PKR 1,000,000.');
            } else if (this.value) {
                clearFieldError(this);
            }
        });
    }

    // Handle request type switching
    const depositRequestType = document.getElementById('depositRequestType');
    const slipSubmissionType = document.getElementById('slipSubmissionType');
    const depositRequestSection = document.getElementById('depositRequestSection');
    const slipSubmissionSection = document.getElementById('slipSubmissionSection');
    const depositRequestCard = document.getElementById('depositRequestCard');
    const slipSubmissionCard = document.getElementById('slipSubmissionCard');

    function switchRequestType(type) {
        if (type === 'deposit') {
            depositRequestSection.style.display = 'block';
            slipSubmissionSection.style.display = 'none';
            depositRequestCard.classList.add('border-primary');
            depositRequestCard.classList.remove('border-secondary');
            slipSubmissionCard.classList.add('border-secondary');
            slipSubmissionCard.classList.remove('border-info');
        } else {
            depositRequestSection.style.display = 'none';
            slipSubmissionSection.style.display = 'block';
            slipSubmissionCard.classList.add('border-info');
            slipSubmissionCard.classList.remove('border-secondary');
            depositRequestCard.classList.add('border-secondary');
            depositRequestCard.classList.remove('border-primary');
        }
    }

    // Event listeners for request type selection
    if (depositRequestType) {
        depositRequestType.addEventListener('change', function() {
            if (this.checked) {
                switchRequestType('deposit');
            }
        });
    }

    if (slipSubmissionType) {
        slipSubmissionType.addEventListener('change', function() {
            if (this.checked) {
                switchRequestType('slip');
            }
        });
    }

    // Card click handlers
    if (depositRequestCard) {
        depositRequestCard.addEventListener('click', function() {
            depositRequestType.checked = true;
            switchRequestType('deposit');
        });
    }

    if (slipSubmissionCard) {
        slipSubmissionCard.addEventListener('click', function() {
            slipSubmissionType.checked = true;
            switchRequestType('slip');
        });
    }

    // Slip submission form handling
    const slipForm = document.getElementById('slipForm');
    const slipSubmitBtn = document.getElementById('slipSubmitBtn');
    const slipFileInput = document.getElementById('slipImage');
    const slipFileLabel = document.querySelector('label[for="slipImage"]');
    const slipImagePreview = document.getElementById('slipImagePreview');
    const slipPreviewImg = document.getElementById('slipPreviewImg');
    const removeSlipImageBtn = document.getElementById('removeSlipImage');
    const slipDescriptionTextarea = document.getElementById('slipDescription');
    const slipCharCount = document.getElementById('slipCharCount');
    const slipAlertContainer = document.getElementById('slipAlertContainer');

    // Slip character counter
    if (slipDescriptionTextarea && slipCharCount) {
        slipDescriptionTextarea.addEventListener('input', function() {
            slipCharCount.textContent = this.value.length;
        });
    }

    // Slip file input handling
    if (slipFileInput) {
        slipFileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Update label
                slipFileLabel.textContent = file.name;
                
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    showSlipAlert('Please select an image file (JPG, PNG, GIF).', 'danger');
                    this.value = '';
                    slipFileLabel.textContent = 'Choose slip image...';
                    return;
                }
                
                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showSlipAlert('File size must be less than 5MB.', 'danger');
                    this.value = '';
                    slipFileLabel.textContent = 'Choose slip image...';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    slipPreviewImg.src = e.target.result;
                    slipImagePreview.style.display = 'block';
                };
                reader.onerror = function() {
                    showSlipAlert('Failed to read file. Please try again.', 'danger');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Remove slip image
    if (removeSlipImageBtn) {
        removeSlipImageBtn.addEventListener('click', function() {
            slipFileInput.value = '';
            slipFileLabel.textContent = 'Choose slip image...';
            slipImagePreview.style.display = 'none';
            clearSlipFieldError(slipFileInput);
        });
    }

    // Slip form submission
    if (slipForm) {
        slipForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitSlip();
        });
    }

    function showSlipAlert(message, type = 'info') {
        const alertHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'}"></i>
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `;
        slipAlertContainer.innerHTML = alertHTML;
        slipAlertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearSlipFieldError(element) {
        element.classList.remove('is-invalid');
        const feedback = element.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.textContent = '';
        }
    }

    function showSlipFieldError(element, message) {
        element.classList.add('is-invalid');
        let feedback = element.parentNode.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            element.parentNode.appendChild(feedback);
        }
        feedback.textContent = message;
    }

    function validateSlipForm() {
        let isValid = true;
        const requiredFields = [
            { name: 'account_name', message: 'Please select an account.' },
            { name: 'slip_image', message: 'Slip image is required.' }
        ];
        
        // Clear previous errors
        requiredFields.forEach(field => {
            const element = slipForm.querySelector(`[name="${field.name}"]`);
            clearSlipFieldError(element);
        });

        // Validate each required field
        requiredFields.forEach(field => {
            const element = slipForm.querySelector(`[name="${field.name}"]`);
            if (!element.value || element.value.trim() === '') {
                showSlipFieldError(element, field.message);
                isValid = false;
            }
        });

        // Additional validation for file
        const fileField = slipForm.querySelector('[name="slip_image"]');
        if (fileField.files.length > 0) {
            const file = fileField.files[0];
            if (!file.type.startsWith('image/')) {
                showSlipFieldError(fileField, 'Please select an image file.');
                isValid = false;
            } else if (file.size > 5 * 1024 * 1024) {
                showSlipFieldError(fileField, 'File size must be less than 5MB.');
                isValid = false;
            }
        }

        return isValid;
    }

    function submitSlip() {
        // Clear previous alerts
        slipAlertContainer.innerHTML = '';

        // Validate form
        if (!validateSlipForm()) {
            showSlipAlert('Please fix the errors below and try again.', 'danger');
            return;
        }

        // Prepare form data
        const formData = new FormData(slipForm);
        
        // Show loading state
        const originalBtnText = slipSubmitBtn.innerHTML;
        slipSubmitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        slipSubmitBtn.disabled = true;
        
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            showSlipAlert('CSRF token not found. Please refresh the page and try again.', 'danger');
            resetSlipButton(originalBtnText);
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
                showSlipAlert('Slip submitted successfully! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                // Handle validation errors
                if (data.errors) {
                    Object.keys(data.errors).forEach(fieldName => {
                        const field = slipForm.querySelector(`[name="${fieldName}"]`);
                        if (field) {
                            showSlipFieldError(field, data.errors[fieldName][0]);
                        }
                    });
                    showSlipAlert('Please fix the validation errors below.', 'danger');
                } else {
                    showSlipAlert(data.error || data.message || 'Failed to submit slip. Please try again.', 'danger');
                }
            }
        })
        .catch(error => {
            console.error('Request failed:', error);
            
            if (error.message.includes('Failed to fetch')) {
                showSlipAlert('Network error. Please check your internet connection and try again.', 'danger');
            } else if (error.message.includes('CSRF')) {
                showSlipAlert('Security token expired. Please refresh the page and try again.', 'danger');
            } else if (error.message.includes('HTTP error')) {
                showSlipAlert('Server error: ' + error.message, 'danger');
            } else {
                showSlipAlert('An unexpected error occurred: ' + error.message, 'danger');
            }
        })
        .finally(() => {
            resetSlipButton(originalBtnText);
        });
    }

    function resetSlipButton(originalText) {
        slipSubmitBtn.innerHTML = originalText;
        slipSubmitBtn.disabled = false;
    }
});
</script>
@endpush
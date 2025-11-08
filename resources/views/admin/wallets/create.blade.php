@extends('layouts.app')

@section('title', 'Assign New Wallet')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Assign New Wallet</h3>
                    <a href="{{ route('wallet.index') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Wallets
                    </a>
                </div>
                <div class="card-body">
                    <form id="assignWalletForm" method="POST" action="{{ route('wallet.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_id">Select User/Rider <span class="text-danger">*</span></label>
                                    <select class="form-control" id="user_id" name="user_id" required>
                                        <option value="">Choose a user...</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}" data-email="{{ $user->email }}" data-role="{{ $user->role }}">
                                            {{ $user->name }} ({{ ucfirst($user->role) }})
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                    @if($users->isEmpty())
                                    <small class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle"></i> No users available for wallet assignment. All eligible users may already have active wallets.
                                    </small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount (PKR) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="amount" name="amount" 
                                           min="1" max="1000000" step="0.01" placeholder="Enter amount" required>
                                    <div class="invalid-feedback"></div>
                                    <small class="form-text text-muted">Minimum: PKR 1, Maximum: PKR 1,000,000</small>
                                </div>
                            </div>
                        </div>

                        <!-- User Preview -->
                        <div id="userPreview" class="alert alert-info" style="display: none;">
                            <h6>Selected User Details:</h6>
                            <div class="row">
                                <div class="col-sm-4"><strong>Name:</strong> <span id="previewName"></span></div>
                                <div class="col-sm-4"><strong>Email:</strong> <span id="previewEmail"></span></div>
                                <div class="col-sm-4"><strong>Role:</strong> <span id="previewRole"></span></div>
                            </div>
                        </div>

                        <!-- Amount Preview -->
                        <div id="amountPreview" class="alert alert-warning" style="display: none;">
                            <h6>Amount Details:</h6>
                            <div class="row">
                                <div class="col-sm-6">
                                    <strong>Assigning Amount:</strong> 
                                    <span id="previewAmount" class="text-primary font-weight-bold"></span>
                                </div>
                                <div class="col-sm-6">
                                    <strong>In Words:</strong> 
                                    <span id="previewWords" class="text-muted"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-block" id="submitBtn" @if($users->isEmpty()) disabled @endif>
                                        <i class="fas fa-save"></i> Assign Wallet
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="reset" class="btn btn-secondary btn-block">
                                        <i class="fas fa-undo"></i> Reset Form
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Success Modal - Completely Independent -->
<div id="customSuccessModal" class="custom-modal" style="display: none;">
    <div class="custom-modal-backdrop"></div>
    <div class="custom-modal-dialog">
        <div class="custom-modal-content">
            <div class="custom-modal-header">
                <h4 class="custom-modal-title">
                    <i class="fas fa-check-circle"></i> Wallet Assigned Successfully
                </h4>
                <button type="button" class="custom-close-btn" id="closeModalBtn">&times;</button>
            </div>
            <div class="custom-modal-body">
                <div id="customSuccessMessage"></div>
            </div>
            <div class="custom-modal-footer">
                <a href="{{ route('wallet.index') }}?success=1" class="btn btn-primary">
                    <i class="fas fa-list"></i> View All Wallets
                </a>
                <button type="button" class="btn btn-success" onclick="location.reload()">
                    <i class="fas fa-plus"></i> Assign Another
                </button>
                <button type="button" class="btn btn-secondary" id="closeModalBtn2">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Error Alert -->
<div class="alert alert-danger alert-dismissible fade" id="errorAlert" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 99999; display: none;">
    <strong>Error!</strong> <span id="errorMessage"></span>
    <button type="button" class="close" data-dismiss="alert">
        <span>&times;</span>
    </button>
</div>
@endsection

@push('styles')
<style>
    .card {
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        border: none;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
    .invalid-feedback {
        display: block;
    }
    #userPreview, #amountPreview {
        border-left: 4px solid #007bff;
    }
    .loading {
        pointer-events: none;
        opacity: 0.6;
    }
    .form-group label {
        font-weight: 600;
    }
    
    /* Custom Modal Styles - Highest Z-Index */
    .custom-modal {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        z-index: 999999 !important;
        overflow: auto !important;
    }
    
    .custom-modal-backdrop {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background-color: rgba(0, 0, 0, 0.6) !important;
        z-index: 999998 !important;
    }
    
    .custom-modal-dialog {
        position: relative !important;
        width: 90% !important;
        max-width: 800px !important;
        margin: 50px auto !important;
        z-index: 999999 !important;
        animation: modalFadeIn 0.3s ease-out;
    }
    
    .custom-modal-content {
        background-color: #fff !important;
        border: none !important;
        border-radius: 10px !important;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4) !important;
        overflow: hidden !important;
        position: relative !important;
        z-index: 999999 !important;
    }
    
    .custom-modal-header {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
        color: white !important;
        padding: 20px 25px !important;
        border-bottom: none !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
    
    .custom-modal-title {
        margin: 0 !important;
        font-size: 1.3rem !important;
        font-weight: 600 !important;
    }
    
    .custom-close-btn {
        background: none !important;
        border: none !important;
        color: white !important;
        font-size: 28px !important;
        font-weight: bold !important;
        cursor: pointer !important;
        line-height: 1 !important;
        padding: 0 !important;
        width: 30px !important;
        height: 30px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 50% !important;
        transition: background-color 0.2s !important;
    }
    
    .custom-close-btn:hover {
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
    
    .custom-modal-body {
        padding: 25px !important;
        max-height: 60vh !important;
        overflow-y: auto !important;
    }
    
    .custom-modal-footer {
        padding: 20px 25px !important;
        background-color: #f8f9fa !important;
        border-top: 1px solid #e9ecef !important;
        display: flex !important;
        justify-content: flex-end !important;
        gap: 10px !important;
    }
    
    /* Success message table styling */
    .custom-success-table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-top: 15px !important;
    }
    
    .custom-success-table td {
        padding: 12px 15px !important;
        border: 1px solid #e9ecef !important;
        vertical-align: middle !important;
    }
    
    .custom-success-table td:first-child {
        background-color: #f8f9fa !important;
        font-weight: 600 !important;
        width: 40% !important;
        color: #495057 !important;
    }
    
    .custom-success-table td:last-child {
        background-color: #fff !important;
    }
    
    /* Animation */
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    /* Success header styling */
    .custom-success-header {
        display: flex !important;
        align-items: center !important;
        padding: 20px !important;
        background: linear-gradient(135deg, #e8f5e8, #d4edda) !important;
        border-radius: 8px !important;
        margin-bottom: 20px !important;
        border: 1px solid #c3e6cb !important;
    }
    
    .custom-success-icon {
        font-size: 3rem !important;
        color: #28a745 !important;
        margin-right: 15px !important;
    }
    
    .custom-success-text h5 {
        color: #155724 !important;
        margin: 0 0 5px 0 !important;
        font-weight: 600 !important;
    }
    
    .custom-success-text p {
        color: #155724 !important;
        margin: 0 !important;
        opacity: 0.8 !important;
    }
    
    /* Force modal to be above everything */
    body.custom-modal-open {
        overflow: hidden !important;
    }
    
    /* Override any conflicting z-index */
    .navbar, .sidebar, .main-sidebar, .content-wrapper, 
    .main-header, .main-footer, .control-sidebar {
        z-index: 1000 !important;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .custom-modal-dialog {
            width: 95% !important;
            margin: 20px auto !important;
        }
        
        .custom-modal-footer {
            flex-direction: column !important;
        }
        
        .custom-modal-footer .btn {
            margin-bottom: 5px !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('assignWalletForm');
    const userSelect = document.getElementById('user_id');
    const amountInput = document.getElementById('amount');
    const submitBtn = document.getElementById('submitBtn');
    const customModal = document.getElementById('customSuccessModal');
    const closeBtn1 = document.getElementById('closeModalBtn');
    const closeBtn2 = document.getElementById('closeModalBtn2');

    // User selection change
    userSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (this.value) {
            document.getElementById('previewName').textContent = selectedOption.text.split(' (')[0];
            document.getElementById('previewEmail').textContent = selectedOption.dataset.email;
            document.getElementById('previewRole').textContent = selectedOption.dataset.role.toUpperCase();
            document.getElementById('userPreview').style.display = 'block';
        } else {
            document.getElementById('userPreview').style.display = 'none';
        }
    });

    // Amount input change
    amountInput.addEventListener('input', function() {
        const amount = parseFloat(this.value);
        if (amount > 0) {
            document.getElementById('previewAmount').textContent = 'PKR ' + amount.toLocaleString('en-PK', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('previewWords').textContent = numberToWords(amount) + ' Rupees';
            document.getElementById('amountPreview').style.display = 'block';
        } else {
            document.getElementById('amountPreview').style.display = 'none';
        }
    });

    // Form reset
    form.addEventListener('reset', function() {
        document.getElementById('userPreview').style.display = 'none';
        document.getElementById('amountPreview').style.display = 'none';
        clearErrors();
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        console.log('Form submitted via AJAX');
        
        clearErrors();
        
        if (!userSelect.value) {
            showFieldError('user_id', 'Please select a user');
            return;
        }
        
        if (!amountInput.value || parseFloat(amountInput.value) < 1) {
            showFieldError('amount', 'Please enter a valid amount');
            return;
        }
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Assigning...';
        submitBtn.disabled = true;
        form.classList.add('loading');

        const formData = new FormData(form);

        fetch('{{ route("wallet.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            
            if (data.success) {
                // Create success message HTML
                const successHtml = `
                    <div class="custom-success-header">
                        <div class="custom-success-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="custom-success-text">
                            <h5>Wallet Assignment Completed Successfully!</h5>
                            <p>The wallet has been assigned to the selected user with all details confirmed.</p>
                        </div>
                    </div>
                    
                    <table class="custom-success-table">
                        <tr>
                            <td><i class="fas fa-user mr-2 text-primary"></i>User Name</td>
                            <td><strong>${data.wallet.user.name}</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-envelope mr-2 text-info"></i>Email Address</td>
                            <td>${data.wallet.user.email}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-user-tag mr-2 text-secondary"></i>User Role</td>
                            <td><span class="badge badge-info px-3 py-1">${data.wallet.user.role.toUpperCase()}</span></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-money-bill-wave mr-2 text-success"></i>Assigned Amount</td>
                            <td><strong class="text-success" style="font-size: 1.1em;">PKR ${parseFloat(data.wallet.assigned_amount).toLocaleString('en-PK', {minimumFractionDigits: 2})}</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-wallet mr-2 text-primary"></i>Current Balance</td>
                            <td><strong class="text-primary" style="font-size: 1.1em;">PKR ${parseFloat(data.wallet.remaining_amount).toLocaleString('en-PK', {minimumFractionDigits: 2})}</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-check-circle mr-2 text-success"></i>Status</td>
                            <td><span class="badge badge-success px-3 py-1">ACTIVE</span></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-calendar-alt mr-2 text-warning"></i>Assignment Date</td>
                            <td>${new Date(data.wallet.assigned_at).toLocaleString('en-US', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true
                            })}</td>
                        </tr>
                    </table>
                `;
                
                document.getElementById('customSuccessMessage').innerHTML = successHtml;
                showCustomModal();
                
                // Reset form
                form.reset();
                document.getElementById('userPreview').style.display = 'none';
                document.getElementById('amountPreview').style.display = 'none';
                
                // Remove assigned user from dropdown
                const assignedOption = userSelect.querySelector(`option[value="${data.wallet.user.id}"]`);
                if (assignedOption) {
                    assignedOption.remove();
                }
                
            } else {
                if (data.errors) {
                    console.log('Validation errors:', data.errors);
                    showErrors(data.errors);
                } else {
                    console.log('Error message:', data.message);
                    showErrorMessage(data.message || 'Something went wrong');
                }
            }
        })
        .catch(error => {
            console.error('AJAX Error:', error);
            showErrorMessage('An error occurred while assigning wallet. Please try again.');
        })
        .finally(() => {
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Assign Wallet';
            submitBtn.disabled = false;
            form.classList.remove('loading');
        });
    });

    // Custom Modal Functions
    function showCustomModal() {
        document.body.classList.add('custom-modal-open');
        customModal.style.display = 'block';
        
        // Focus trap for accessibility
        setTimeout(() => {
            closeBtn1.focus();
        }, 300);
    }

    function hideCustomModal() {
        customModal.style.display = 'none';
        document.body.classList.remove('custom-modal-open');
    }

    // Modal close events
    closeBtn1.addEventListener('click', hideCustomModal);
    closeBtn2.addEventListener('click', hideCustomModal);

    // Close on backdrop click
    customModal.addEventListener('click', function(e) {
        if (e.target === customModal || e.target.classList.contains('custom-modal-backdrop')) {
            hideCustomModal();
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && customModal.style.display === 'block') {
            hideCustomModal();
        }
    });

    function clearErrors() {
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
    }

    function showErrors(errors) {
        for (let field in errors) {
            showFieldError(field, errors[field][0]);
        }
    }
    
    function showFieldError(fieldName, message) {
        const input = document.querySelector(`[name="${fieldName}"]`);
        if (input) {
            const feedback = input.parentNode.querySelector('.invalid-feedback');
            
            input.classList.add('is-invalid');
            if (feedback) {
                feedback.textContent = message;
            }
        }
    }

    function showErrorMessage(message) {
        document.getElementById('errorMessage').textContent = message;
        const alert = document.getElementById('errorAlert');
        alert.style.display = 'block';
        alert.classList.add('show');
        
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => {
                alert.style.display = 'none';
            }, 150);
        }, 5000);
    }

    function numberToWords(num) {
        if (num === 0) return 'Zero';
        
        const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
        const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        const thousands = ['', 'Thousand', 'Million', 'Billion'];

        function convertHundreds(n) {
            let result = '';
            
            if (n >= 100) {
                result += ones[Math.floor(n / 100)] + ' Hundred ';
                n %= 100;
            }
            
            if (n >= 20) {
                result += tens[Math.floor(n / 10)] + ' ';
                n %= 10;
            } else if (n >= 10) {
                result += teens[n - 10] + ' ';
                return result;
            }
            
            if (n > 0) {
                result += ones[n] + ' ';
            }
            
            return result;
        }

        let words = '';
        let chunkCount = 0;
        
        while (num > 0) {
            if (num % 1000 !== 0) {
                words = convertHundreds(num % 1000) + thousands[chunkCount] + ' ' + words;
            }
            num = Math.floor(num / 1000);
            chunkCount++;
        }
        
        return words.trim();
    }
});
</script>
@endpush
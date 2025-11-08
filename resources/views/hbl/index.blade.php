@extends('layouts.app')

@section('title', 'HBL Konnect Management')

@push('styles')
{{-- Add this to your @push('styles') section --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: 1px solid #e3e6f0;
    }
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .text-gray-800 {
        color: #5a5c69 !important;
    }
    .text-gray-300 {
        color: #dddfeb !important;
    }
    .rider-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin: 15px 0;
    }
    .transaction-row:hover {
        background-color: #f8f9fc;
    }
    .badge {
        font-size: 0.75rem;
    }
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }
    
    /* Enhanced Table Styling */
    #hblTransactionsTable {
        font-size: 0.875rem;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #hblTransactionsTable th {
        background-color: #343a40 !important;
        color: white !important;
        border: none !important;
        padding: 12px 8px !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    #hblTransactionsTable td {
        padding: 10px 8px !important;
        border-bottom: 1px solid #e9ecef !important;
        border-left: none !important;
        border-right: none !important;
        vertical-align: middle !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .transaction-row {
        transition: all 0.2s ease;
    }
    
    .transaction-row:hover {
        background-color: #f8f9fc !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Responsive Button Groups */
    .btn-group-vertical .btn {
        border-radius: 0.25rem !important;
        margin-bottom: 2px;
        min-width: 32px;
        height: 28px;
        padding: 2px 6px;
        font-size: 0.75rem;
    }
    
    .btn-group-vertical .btn:last-child {
        margin-bottom: 0;
    }
    
    /* Enhanced Pagination */
    .custom-pagination .pagination {
        margin-bottom: 0;
        gap: 2px;
    }
    
    .custom-pagination .page-link {
        border: 1px solid #dee2e6;
        color: #495057;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        border-radius: 0.375rem !important;
        margin: 0 1px;
        transition: all 0.2s ease;
    }
    
    .custom-pagination .page-link:hover {
        background-color: #e9ecef;
        border-color: #adb5bd;
        color: #495057;
        transform: translateY(-1px);
    }
    
    .custom-pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
        font-weight: 600;
    }
    
    .custom-pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
        opacity: 0.5;
    }
    
    /* Badge Improvements */
    .badge {
        font-weight: 500 !important;
        letter-spacing: 0.3px;
    }
    
    .badge.fs-6 {
        font-size: 0.75rem !important;
        padding: 0.35em 0.65em;
    }
    
    /* Text Truncation */
    .text-truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    /* Responsive Improvements */
    @media (max-width: 768px) {
        #hblTransactionsTable {
            font-size: 0.75rem;
        }
        
        #hblTransactionsTable th,
        #hblTransactionsTable td {
            padding: 6px 4px !important;
        }
        
        .btn-group-vertical .btn {
            min-width: 28px;
            height: 24px;
            padding: 1px 4px;
            font-size: 0.7rem;
        }
        
        .badge {
            font-size: 0.65rem !important;
            padding: 0.25em 0.5em;
        }
    }
    
    /* Table Container */
    .table-responsive {
        border-radius: 0.375rem;
        box-shadow: 0 0 0 1px rgba(0,0,0,0.05);
        max-height: 70vh;
        overflow-y: auto;
    }
    
    /* Sticky Header Enhancement */
    .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    /* Loading States */
    .btn.loading {
        position: relative;
        color: transparent !important;
    }
    
    .btn.loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid transparent;
        border-top-color: currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-university text-primary"></i> HBL Konnect Management
                </h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-info" id="checkBalanceBtn">
                        <i class="fas fa-wallet"></i> Check Balance
                    </button>
                    <button type="button" class="btn btn-success" onclick="exportTransactions()">
                        <i class="fas fa-download"></i> Export CSV
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Transactions
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ number_format($stats['total_transactions']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Successful
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ number_format($stats['successful_transactions']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                Failed
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ number_format($stats['failed_transactions']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Total Amount
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">PKR {{ number_format($stats['total_amount'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row">
        {{-- Rider Management Card --}}
        @if(!auth()->user()->isViewer())
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-primary">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="fas fa-motorcycle"></i> Rider Management
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Rider Search Form --}}
                    <form id="riderForm">
                        @csrf
                        <div class="mb-3">
                            <label for="riderId" class="form-label">Rider ID</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                <input type="text" class="form-control" id="riderId" name="rider_id" 
                                       placeholder="Enter Rider ID" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Get Rider Details
                        </button>
                    </form>

                    {{-- Loading Spinner --}}
                    <div id="riderLoading" class="text-center mt-3" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Fetching rider details...</p>
                    </div>

                    {{-- Rider Details --}}
                    <div id="riderDetails" class="mt-4" style="display: none;">
                        <div class="rider-info-card">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-user"></i> Rider Details
                            </h6>
                            <div id="riderInfo"></div>
                        </div>
                        
                        {{-- Amount Deduction Form --}}
                        <form id="deductionForm" class="mt-3">
                            @csrf
                            <input type="hidden" id="selectedRiderId" name="rider_id">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount to Deduct (PKR)</label>
                                <div class="input-group">
                                    <span class="input-group-text">PKR</span>
                                    <input type="number" class="form-control" id="amount" name="amount" 
                                           step="0.01" min="1" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description (Optional)</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="2" placeholder="Reason for deduction..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-minus-circle"></i> Deduct Amount
                            </button>
                        </form>

                        {{-- Rider History Button --}}
                        <button type="button" class="btn btn-outline-info w-100 mt-2" id="viewHistoryBtn">
                            <i class="fas fa-history"></i> View Transaction History
                        </button>
                    </div>
                </div>
            </div>

            {{-- API Response Card --}}
            <div class="card shadow mt-4">
                <div class="card-header py-3 bg-success">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="fas fa-code"></i> API Response
                    </h6>
                </div>
                <div class="card-body">
                    <pre id="apiResponse" class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto; font-size: 12px;">
No API response yet...
                    </pre>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="clearApiResponse()">
                        <i class="fas fa-trash"></i> Clear
                    </button>
                </div>
            </div>
        </div>
        @endif

        {{-- Transactions Table --}}
        <div class="@if(auth()->user()->isViewer()) col-12 @else col-lg-8 @endif">
            <div class="card shadow">
                <div class="card-header py-3 bg-dark">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="fas fa-table"></i> Recent Transactions
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Filters --}}
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="success">Success</option>
                                <option value="failed">Failed</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="riderFilter" placeholder="Filter by Rider ID">
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-primary" onclick="refreshTable()">
                                <i class="fas fa-sync"></i> Refresh
                            </button>
                        </div>
                    </div>

                    {{-- Transactions Table --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-striped" id="hblTransactionsTable">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th class="text-center" style="width: 70px; min-width: 70px;">
                                        <small class="fw-bold">ID</small>
                                    </th>
                                    <th style="width: 130px; min-width: 130px;">
                                        <small class="fw-bold">Rider ID</small>
                                    </th>
                                    <th style="width: 180px; min-width: 180px;">
                                        <small class="fw-bold">Name</small>
                                    </th>
                                    <th class="text-end" style="width: 130px; min-width: 130px;">
                                        <small class="fw-bold">Amount</small>
                                    </th>
                                    <th class="text-center" style="width: 100px; min-width: 100px;">
                                        <small class="fw-bold">Status</small>
                                    </th>
                                    <th style="width: 140px; min-width: 140px;">
                                        <small class="fw-bold">Date</small>
                                    </th>
                                    <th class="text-center" style="width: 140px; min-width: 140px;">
                                        <small class="fw-bold">Actions</small>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr class="transaction-row">
                                    <td class="text-center align-middle">
                                        <span class="badge bg-light text-dark border fs-6">#{{ $transaction->id }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-primary text-truncate" 
                                                  style="max-width: 110px; font-size: 0.75rem;" 
                                                  title="{{ $transaction->rider_id }}">
                                                {{ Str::limit($transaction->rider_id, 15) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <div class="text-truncate fw-medium" 
                                             style="max-width: 160px;" 
                                             title="{{ $transaction->rider_name ?? 'N/A' }}">
                                            {{ Str::limit($transaction->rider_name ?? 'N/A', 20) }}
                                        </div>
                                    </td>
                                    <td class="text-end align-middle">
                                        <span class="fw-bold text-danger">
                                            -₨{{ number_format($transaction->deducted_amount ?? $transaction->amount, 2) }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        @php
                                            $status = $transaction->transaction_status ?? $transaction->status ?? 'unknown';
                                            $badgeClass = match($status) {
                                                'success' => 'bg-success',
                                                'failed' => 'bg-danger',
                                                'pending' => 'bg-warning text-dark',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} fs-6">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="small">
                                            <div class="fw-medium text-nowrap">{{ $transaction->created_at->format('M d, Y') }}</div>
                                            <div class="text-muted text-nowrap">{{ $transaction->created_at->format('h:i A') }}</div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group-vertical btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-info btn-sm mb-1" 
                                                    onclick="viewTransaction({{ $transaction->id }})" 
                                                    title="View Details">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </button>
                                            @if($transaction->transaction_id)
                                            <button type="button" class="btn btn-outline-warning btn-sm mb-1" 
                                                    onclick="checkTransactionStatus('{{ $transaction->transaction_id }}')" 
                                                    title="Check Status">
                                                <i class="fas fa-sync fa-xs"></i>
                                            </button>
                                            @endif
                                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteTransaction({{ $transaction->id }})" 
                                                    title="Delete">
                                                <i class="fas fa-trash fa-xs"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h6 class="text-muted">No transactions found</h6>
                                            <p class="text-muted small mb-0">Start by searching for a rider and making a transaction</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Enhanced Pagination --}}
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                        <div class="mb-2 mb-md-0">
                            <small class="text-muted">
                                Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} 
                                of {{ $transactions->total() }} transactions
                            </small>
                        </div>
                        <div class="custom-pagination">
                            {{ $transactions->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // CSRF Token Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Get Rider Details
    $('#riderForm').on('submit', function(e) {
        e.preventDefault();
        
        const riderId = $('#riderId').val();
        if (!riderId) {
            Swal.fire('Error', 'Please enter a Rider ID', 'error');
            return;
        }

        $('#riderLoading').show();
        $('#riderDetails').hide();

        $.ajax({
            url: '{{ route("hbl.get-rider") }}',
            method: 'POST',
            data: { rider_id: riderId },
            success: function(response) {
                $('#riderLoading').hide();
                
                if (response.success) {
                    displayRiderInfo(response.rider);
                    $('#selectedRiderId').val(riderId);
                    $('#riderDetails').show();
                    updateApiResponse(response);
                    
                    Swal.fire('Success', 'Rider details loaded successfully', 'success');
                } else {
                    Swal.fire('Error', response.message || 'Failed to fetch rider details', 'error');
                    updateApiResponse(response);
                }
            },
            error: function(xhr) {
                $('#riderLoading').hide();
                const response = xhr.responseJSON;
                Swal.fire('Error', response?.message || 'Network error occurred', 'error');
                updateApiResponse(response || { error: 'Network error' });
            }
        });
    });

    // Display Rider Information
    function displayRiderInfo(rider) {
        const html = `
            <div class="row">
                <div class="col-6">
                    <strong>Name:</strong><br>
                    <span>${rider.name || 'N/A'}</span>
                </div>
                <div class="col-6">
                    <strong>Phone:</strong><br>
                    <span>${rider.phone || 'N/A'}</span>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-6">
                    <strong>Balance:</strong><br>
                    <span class="badge bg-light text-dark">PKR ${parseFloat(rider.balance || 0).toFixed(2)}</span>
                </div>
                <div class="col-6">
                    <strong>Status:</strong><br>
                    <span class="badge bg-light text-dark">${rider.status || 'Active'}</span>
                </div>
            </div>
        `;
        $('#riderInfo').html(html);
    }

    // Deduct Amount
    $('#deductionForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const amount = $('#amount').val();
        
        if (!amount || amount <= 0) {
            Swal.fire('Error', 'Please enter a valid amount', 'error');
            return;
        }

        Swal.fire({
            title: 'Confirm Deduction',
            text: `Are you sure you want to deduct PKR ${amount}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, deduct it!'
        }).then((result) => {
            if (result.isConfirmed) {
                performDeduction(formData);
            }
        });
    });

    function performDeduction(formData) {
        const submitBtn = $('#deductionForm button[type="submit"]');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        $.ajax({
            url: '{{ route("hbl.deduct-amount") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                submitBtn.prop('disabled', false).html('<i class="fas fa-minus-circle"></i> Deduct Amount');
                
                if (response.success) {
                    Swal.fire('Success!', 'Amount deducted successfully', 'success');
                    $('#deductionForm')[0].reset();
                    updateApiResponse(response);
                    setTimeout(() => location.reload(), 2000);
                } else {
                    Swal.fire('Error', response.message || 'Deduction failed', 'error');
                    updateApiResponse(response);
                }
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html('<i class="fas fa-minus-circle"></i> Deduct Amount');
                const response = xhr.responseJSON;
                Swal.fire('Error', response?.message || 'Network error occurred', 'error');
                updateApiResponse(response || { error: 'Network error' });
            }
        });
    }

    // Check Balance
    $('#checkBalanceBtn').on('click', function() {
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Checking...');

        $.ajax({
            url: '{{ route("hbl.get-balance") }}',
            method: 'GET',
            success: function(response) {
                btn.prop('disabled', false).html('<i class="fas fa-wallet"></i> Check Balance');
                updateApiResponse(response);
                
                if (response.success) {
                    const balance = response.data.balance || 0;
                    Swal.fire('Account Balance', `PKR ${parseFloat(balance).toFixed(2)}`, 'info');
                } else {
                    Swal.fire('Error', response.error || 'Failed to get balance', 'error');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fas fa-wallet"></i> Check Balance');
                const response = xhr.responseJSON;
                Swal.fire('Error', response?.message || 'Network error occurred', 'error');
                updateApiResponse(response || { error: 'Network error' });
            }
        });
    });

    // View Transaction History
    $('#viewHistoryBtn').on('click', function() {
        const riderId = $('#selectedRiderId').val();
        if (!riderId) return;

        $.ajax({
            url: '{{ route("hbl.rider-history") }}',
            method: 'POST',
            data: { rider_id: riderId },
            success: function(response) {
                if (response.success) {
                    displayTransactionHistory(response.transactions, response.total_deductions);
                } else {
                    Swal.fire('Error', 'Failed to load transaction history', 'error');
                }
            }
        });
    });

    function displayTransactionHistory(transactions, totalDeductions) {
        let html = `
            <div class="mb-3">
                <strong>Total Deductions: PKR ${parseFloat(totalDeductions).toFixed(2)}</strong>
            </div>
            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        transactions.forEach(transaction => {
            const statusClass = transaction.status === 'success' ? 'success' : 
                              transaction.status === 'failed' ? 'danger' : 'warning';
            html += `
                <tr>
                    <td><small>${new Date(transaction.created_at).toLocaleDateString()}</small></td>
                    <td>PKR ${parseFloat(transaction.amount).toFixed(2)}</td>
                    <td><span class="badge bg-${statusClass}">${transaction.status}</span></td>
                    <td><small>${transaction.description || 'N/A'}</small></td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';

        Swal.fire({
            title: 'Transaction History',
            html: html,
            width: 800,
            showCloseButton: true,
            showConfirmButton: false
        });
    }

    // Check Transaction Status
    function checkTransactionStatus(transactionId) {
        $.ajax({
            url: '{{ route("hbl.check-status") }}',
            method: 'POST',
            data: { transaction_id: transactionId },
            success: function(response) {
                updateApiResponse(response);
                if (response.success) {
                    const status = response.data.status || 'Unknown';
                    Swal.fire('Transaction Status', `Status: ${status}`, 'info');
                } else {
                    Swal.fire('Error', 'Failed to check status', 'error');
                }
            }
        });
    }

    // Delete Transaction
    function deleteTransaction(transactionId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/hbl/transaction/${transactionId}`,
                    method: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', 'Transaction has been deleted.', 'success');
                            location.reload();
                        } else {
                            Swal.fire('Error', 'Failed to delete transaction', 'error');
                        }
                    }
                });
            }
        });
    }

    // View Transaction Details
    function viewTransaction(transactionId) {
        Swal.fire('Info', 'Transaction details feature coming soon', 'info');
    }

    // Export Transactions
    function exportTransactions() {
        window.location.href = '{{ route("hbl.export") }}';
    }

    // Refresh Table
    function refreshTable() {
        location.reload();
    }

    // Update API Response Display
    function updateApiResponse(response) {
        $('#apiResponse').text(JSON.stringify(response, null, 2));
    }

    // Clear API Response
    function clearApiResponse() {
        $('#apiResponse').text('No API response yet...');
    }
</script>
@endpush
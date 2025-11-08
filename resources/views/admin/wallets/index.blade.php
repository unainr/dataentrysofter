@extends('layouts.app')
    
    @section('title', 'Wallet Management')
    
    @section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header">
                    <h1><i class="fas fa-wallet"></i> Wallet Management</h1>
                    <a href="{{ route('wallet.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Assign New Wallet
                    </a>
                </div>
            </div>
        </div>
    
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h4>{{ $statistics['total_wallets'] }}</h4>
                        <p class="mb-0">Active Wallets</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                        <h4>PKR {{ number_format($statistics['total_assigned'], 2) }}</h4>
                        <p class="mb-0">Total Assigned</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-credit-card fa-2x mb-2"></i>
                        <h4>PKR {{ number_format($statistics['total_spent'], 2) }}</h4>
                        <p class="mb-0">Total Spent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-piggy-bank fa-2x mb-2"></i>
                        <h4>PKR {{ number_format($statistics['total_remaining'], 2) }}</h4>
                        <p class="mb-0">Total Remaining</p>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Wallets Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Active Wallets</h5>
                    </div>
                    <div class="card-body">
                        @if($wallets->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>User</th>
                                            <th>Assigned Amount</th>
                                            <th>Spent</th>
                                            <th>Remaining</th>
                                            <th>Progress</th>
                                            <th>Assigned By</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($wallets as $wallet)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $wallet->user->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $wallet->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-primary">
                                                    PKR {{ number_format($wallet->latest_deposit_amount ?? $wallet->assigned_amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-danger">
                                                    PKR {{ number_format($wallet->spent_amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-success">
                                                    PKR {{ number_format($wallet->remaining_amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $percentage = $wallet->assigned_amount > 0 ? ($wallet->spent_amount / $wallet->assigned_amount) * 100 : 0;
                                                    $progressClass = $percentage < 50 ? 'bg-success' : ($percentage < 80 ? 'bg-warning' : 'bg-danger');
                                                @endphp
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar {{ $progressClass }}" 
                                                         role="progressbar" 
                                                         style="width: {{ $percentage }}%"
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        {{ number_format($percentage, 1) }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <small>
                                                    {{ $wallet->assignedBy->name }}<br>
                                                    <span class="text-muted">{{ $wallet->assigned_at->format('M d, Y') }}</span>
                                                </small>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $wallet->created_at->format('M d, Y h:i A') }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('wallet.show', $wallet) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <!-- <a href="{{ route('wallet.edit', $wallet) }}" 
                                                       class="btn btn-sm btn-outline-warning" 
                                                       title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            title="Deactivate"
                                                            onclick="confirmDeactivate({{ $wallet->id }})">
                                                        <i class="fas fa-ban"></i>
                                                    </button> -->
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
    
                            <!-- Custom Pagination -->
                            <div class="simple-pagination">
                                @if ($wallets->onFirstPage())
                                    <span class="page-btn disabled">← Previous</span>
                                @else
                                    <a href="{{ $wallets->previousPageUrl() }}" class="page-btn">← Previous</a>
                                @endif
                                
                                <span class="page-info">
                                    Showing {{ $wallets->firstItem() }} to {{ $wallets->lastItem() }} of {{ $wallets->total() }} results
                                </span>
                                
                                @if ($wallets->hasMorePages())
                                    <a href="{{ $wallets->nextPageUrl() }}" class="page-btn">Next →</a>
                                @else
                                    <span class="page-btn disabled">Next →</span>
                                @endif
                            </div>
                            
                            <!-- Page Numbers -->
                            @if ($wallets->lastPage() > 1)
                            <div class="pagination-wrapper">
                                <div class="pagination">
                                    @for ($i = 1; $i <= $wallets->lastPage(); $i++)
                                        @if ($i == $wallets->currentPage())
                                            <span class="page-item active">
                                                <span class="page-link">{{ $i }}</span>
                                            </span>
                                        @else
                                            <a href="{{ $wallets->url($i) }}" class="page-item">
                                                <span class="page-link">{{ $i }}</span>
                                            </a>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            @endif
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-wallet fa-5x text-muted mb-3"></i>
                                <h4 class="text-muted">No Active Wallets</h4>
                                <p class="text-muted">No wallets have been assigned yet.</p>
                                <a href="{{ route('wallet.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Assign First Wallet
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Deactivate Confirmation Modal -->
    <div class="modal fade" id="deactivateModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i> Confirm Deactivation
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to deactivate this wallet?</p>
                    <p class="text-warning">
                        <i class="fas fa-warning"></i> This action cannot be undone. The user will no longer be able to use this wallet for payments.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeactivateBtn">
                        <i class="fas fa-ban"></i> Deactivate Wallet
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endsection
    
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-header h1 {
            color: #333;
            margin-bottom: 0;
        }
        .stats-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .progress {
            background-color: #e9ecef;
        }
        .table-responsive {
            border-radius: 0.375rem;
            overflow-x: auto;
        }
        .btn-group .btn {
            border-radius: 0.25rem !important;
            margin-right: 2px;
        }
        
        /* Enhanced responsive table styling for many entries */
        .table-responsive {
        max-height: 70vh;
        overflow-y: auto;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        }
        
        .table {
        min-width: 1200px;
        margin-bottom: 0;
        font-size: 0.9rem;
        }
        
        .table thead th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa;
        z-index: 10;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        padding: 12px 8px;
        white-space: nowrap;
        }
        
        .table td, .table th {
        padding: 10px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #dee2e6;
        }
        
        /* User column - allow wrapping but control width */
        .table td:first-child {
        min-width: 180px;
        max-width: 200px;
        white-space: normal;
        position: sticky;
        left: 0;
        background-color: white;
        z-index: 5;
        border-right: 1px solid #dee2e6;
        }
        
        .table thead th:first-child {
        position: sticky;
        left: 0;
        z-index: 15;
        background-color: #f8f9fa;
        border-right: 1px solid #dee2e6;
        }
        
        .table td:first-child div {
        max-width: 180px;
        }
        
        .table td:first-child strong {
        display: block;
        font-size: 0.9rem;
        line-height: 1.2;
        margin-bottom: 2px;
        word-wrap: break-word;
        }
        
        .table td:first-child small {
        display: block;
        font-size: 0.75rem;
        color: #6c757d;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
        }
        
        /* Amount columns */
        .table td:nth-child(2),
        .table td:nth-child(3),
        .table td:nth-child(4) {
        min-width: 120px;
        text-align: right;
        font-weight: 600;
        }
        
        /* Progress column */
        .table td:nth-child(5) {
        min-width: 150px;
        }
        
        /* Assigned by column */
        .table td:nth-child(6) {
        min-width: 140px;
        font-size: 0.8rem;
        }
        
        /* Date column */
        .table td:nth-child(7) {
        min-width: 120px;
        font-size: 0.8rem;
        }
        
        /* Actions column */
        .table td:nth-child(8) {
        min-width: 100px;
        position: sticky;
        right: 0;
        background-color: white;
        z-index: 5;
        border-left: 1px solid #dee2e6;
        }
        
        .table thead th:nth-child(8) {
        position: sticky;
        right: 0;
        z-index: 15;
        background-color: #f8f9fa;
        border-left: 1px solid #dee2e6;
        }
        
        /* Pagination improvements */
        .pagination-wrapper {
        background-color: #f8f9fa;
        padding: 15px;
        border-top: 1px solid #dee2e6;
        border-radius: 0 0 0.375rem 0.375rem;
        }
        
        .pagination {
        margin-bottom: 0;
        justify-content: center;
        flex-wrap: wrap;
        }
        
        .pagination .page-item {
        margin: 2px;
        }
        
        .pagination .page-link {
        color: #495057;
        background-color: #fff;
        border: 1px solid #dee2e6;
        padding: 10px 15px;
        border-radius: 0.375rem;
        font-size: 0.9rem;
        min-width: 45px;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s ease;
        }
        
        .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(0,123,255,0.3);
        }
        
        .pagination .page-link:hover:not(.disabled) {
        background-color: #e9ecef;
        border-color: #adb5bd;
        color: #495057;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #f8f9fa;
        border-color: #dee2e6;
        cursor: not-allowed;
        opacity: 0.6;
        }
        
        /* Fix for pagination arrows - replace with text */
        .pagination .page-link[rel="prev"]::before {
        content: "← Previous";
        }
        
        .pagination .page-link[rel="next"]::before {
        content: "Next →";
        }
        
        .pagination .page-link[rel="prev"],
        .pagination .page-link[rel="next"] {
        font-size: 0;
        min-width: auto;
        padding: 10px 20px;
        }
        
        .pagination .page-link[rel="prev"]::before,
        .pagination .page-link[rel="next"]::before {
        font-size: 0.9rem;
        }
        
        /* Alternative: Simple text-based pagination */
        .simple-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 20px;
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
        border-radius: 0 0 0.375rem 0.375rem;
        }
        
        .simple-pagination .page-info {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0 15px;
        }
        
        .simple-pagination .page-btn {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 0.375rem;
        text-decoration: none;
        font-size: 0.9rem;
        transition: background-color 0.2s;
        }
        
        .simple-pagination .page-btn:hover {
        background-color: #0056b3;
        color: white;
        text-decoration: none;
        }
        
        .simple-pagination .page-btn.disabled {
        background-color: #6c757d;
        cursor: not-allowed;
        opacity: 0.6;
        }
        
        /* Mobile responsiveness */
        @media (max-width: 768px) {
        .page-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
        }
        
        .stats-card {
        margin-bottom: 15px;
        }
        
        .table {
        font-size: 0.8rem;
        }
        
        .table td:first-child {
        min-width: 150px;
        max-width: 150px;
        }
        
        .table td:first-child strong {
        font-size: 0.8rem;
        }
        
        .table td:first-child small {
        font-size: 0.7rem;
        }
        }
        
        /* Loading state for table */
        .table-loading {
        position: relative;
        }
        
        .table-loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        z-index: 20;
        }
    </style>
    @endpush
    
    @push('scripts')
    <script>
    let walletToDeactivate = null;
    
    function confirmDeactivate(walletId) {
        walletToDeactivate = walletId;
        $('#deactivateModal').modal('show');
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const confirmBtn = document.getElementById('confirmDeactivateBtn');
        
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                if (walletToDeactivate) {
                    // Show loading state
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deactivating...';
                    this.disabled = true;
    
                    // Create form and submit
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/wallet/${walletToDeactivate}`;
                    form.style.display = 'none';
    
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
    
                    const tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    tokenInput.name = '_token';
                    tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
                    form.appendChild(methodInput);
                    form.appendChild(tokenInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    });
    </script>
    @endpush
@extends('layouts.app')

@section('title', 'Deposit Requests')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-inbox"></i> Deposit Requests</h1>
                <p class="text-muted">Review and manage user deposit requests</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h3>{{ $stats['pending'] }}</h3>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3>{{ $stats['approved'] }}</h3>
                    <p class="mb-0">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                    <h3>{{ $stats['rejected'] }}</h3>
                    <p class="mb-0">Rejected</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-list fa-2x mb-2"></i>
                    <h3>{{ $stats['total'] }}</h3>
                    <p class="mb-0">Total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-filter"></i> Filter Deposit Requests</h6>
                </div>
                <div class="card-body">
                    <form method="GET" class="row">
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="user" class="form-label">User</label>
                            <input type="text" name="user" id="user" class="form-control" placeholder="Search by user name..." value="{{ request('user') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="account" class="form-label">Account</label>
                            <select name="account" id="account" class="form-control">
                                <option value="">All Accounts</option>
                                @php
                                    $accounts = \App\Models\DepositRequest::distinct('account_name')->pluck('account_name')->sort();
                                @endphp
                                @foreach($accounts as $account)
                                    <option value="{{ $account }}" {{ request('account') === $account ? 'selected' : '' }}>{{ $account }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-table"></i> Deposit Requests
                        <span class="badge badge-secondary ml-2">{{ $requests->total() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($requests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Account</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Deposit Slip</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($requests as $request)
                                <tr class="{{ $request->status === 'pending' ? 'table-warning' : '' }}">
                                    <td><strong>#{{ $request->id }}</strong></td>
                                    <td>
                                        <div>
                                            <strong>{{ $request->user->name }}</strong><br>
                                            <small class="text-muted">{{ $request->user->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-success">
                                            PKR {{ number_format($request->requested_amount, 2) }}
                                        </span>
                                    </td>
                                    <td>{{ $request->account_name }}</td>
                                    <td>
                                        <span class="badge {{ $request->getStatusBadgeClass() }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $request->created_at->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $request->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($request->deposit_slip)
                                        <a href="{{ route('ledger.slip-image', $request->id) }}" class="btn btn-sm btn-outline-primary" title="View Slip">
                                            <i class="fas fa-image"></i> View
                                        </a>
                                        @else
                                        <span class="text-muted">No image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('ledger.request-details', $request->id) }}" class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($request->status === 'pending')
                                        <a href="{{ route('ledger.review', $request->id) }}" class="btn btn-sm btn-success" title="Review Request">
                                            <i class="fas fa-gavel"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Enhanced Pagination -->
                    @if($requests->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4 p-3 border-top bg-light">
                        <div class="pagination-info">
                            <small class="text-muted">
                                Showing {{ $requests->firstItem() }} to {{ $requests->lastItem() }} 
                                of {{ $requests->total() }} results
                            </small>
                        </div>
                        <div class="pagination-wrapper">
                            {{ $requests->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No deposit requests found</h4>
                        <p class="text-muted">Deposit requests will appear here when users submit them.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals removed - now using separate pages -->

@endsection

@push('styles')
<style>
    .required:after {
        content: " *";
        color: #e74c3c;
    }
    
    .table-warning {
        background-color: rgba(255, 193, 7, 0.1) !important;
    }
    
    .card {
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    .modal-lg {
        max-width: 900px;
    }
    
    #depositSlipImage {
        max-height: 70vh;
        object-fit: contain;
    }

    /* Enhanced Pagination Styles */
    .pagination-wrapper .pagination {
        margin: 0;
        gap: 2px;
    }

    .pagination-wrapper .page-link {
        border: 1px solid #dee2e6;
        color: #667eea;
        padding: 8px 12px;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 6px;
        transition: all 0.2s ease;
        margin: 0 1px;
    }

    .pagination-wrapper .page-link:hover {
        background-color: #667eea;
        border-color: #667eea;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(102, 126, 234, 0.2);
    }

    .pagination-wrapper .page-item.active .page-link {
        background-color: #667eea;
        border-color: #667eea;
        color: white;
        box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
    }

    .pagination-wrapper .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #f8f9fa;
        border-color: #dee2e6;
        opacity: 0.6;
    }

    .pagination-wrapper .page-item:first-child .page-link,
    .pagination-wrapper .page-item:last-child .page-link {
        border-radius: 6px;
    }

    .pagination-info {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
    }

    /* Responsive pagination */
    @media (max-width: 768px) {
        .pagination-wrapper .pagination {
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .pagination-wrapper .page-link {
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        
        .pagination-info {
            text-align: center;
            margin-bottom: 10px;
            font-size: 0.8rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: center;
        }
    }

    /* Hide pagination numbers on very small screens, keep only prev/next */
    @media (max-width: 576px) {
        .pagination-wrapper .page-item:not(.disabled):not(.active) {
            display: none;
        }
        
        .pagination-wrapper .page-item:first-child,
        .pagination-wrapper .page-item:last-child,
        .pagination-wrapper .page-item.active {
            display: block;
        }
    }
</style>
@endpush

@push('scripts')
<script>
// All modal-related JavaScript removed - now using separate pages
console.log('Admin deposit requests page loaded - using separate pages for all actions');
</script>
@endpush
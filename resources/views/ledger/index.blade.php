@extends('layouts.app')

@section('title', 'Deposit Ledger - Data Entry System')

@section('styles')
<style>
    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border-left: 4px solid;
        transition: all 0.3s ease;
        margin-bottom: 1rem;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .stats-card.primary { border-left-color: #667eea; }
    .stats-card.success { border-left-color: #1cc88a; }
    .stats-card.warning { border-left-color: #f6c23e; }
    .stats-card.danger { border-left-color: #e74a3b; }
    .stats-card.info { border-left-color: #36b9cc; }

    .stats-number {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stats-label {
        color: #6c757d;
        font-size: 0.9rem;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .filter-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .filter-header {
        background: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 1.5rem;
        border-radius: 10px 10px 0 0;
    }

    .filter-body {
        padding: 1.5rem;
    }

    .ledger-table {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .table thead th {
        border: none;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 15px 12px;
    }

    .table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #e3e6f0;
    }

    .table tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.04);
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .status-approved {
        background: #d1edff;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .status-rejected {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .amount-display {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .user-info {
        display: flex;
        align-items: center;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        margin-right: 10px;
        font-size: 0.9rem;
    }

    .btn-action {
        padding: 5px 10px;
        font-size: 0.8rem;
        border-radius: 5px;
        margin: 2px;
    }

    .empty-state {
        padding: 3rem 2rem;
        text-align: center;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
    }

    .breadcrumb-item a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: white;
    }

    .export-btn {
        background: linear-gradient(45deg, #28a745, #20c997);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 5px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .export-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        color: white;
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
@endsection

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-2">
                    <i class="fas fa-book me-2"></i>Deposit Ledger
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Deposit Ledger</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <button class="btn export-btn" onclick="exportLedger()">
                    <i class="fas fa-download me-2"></i>Export CSV
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="stats-card primary">
                <div class="stats-number text-primary">{{ $stats['total_requests'] }}</div>
                <div class="stats-label">Total Requests</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="stats-card warning">
                <div class="stats-number text-warning">{{ $stats['pending_requests'] }}</div>
                <div class="stats-label">Pending</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="stats-card success">
                <div class="stats-number text-success">{{ $stats['approved_requests'] }}</div>
                <div class="stats-label">Approved</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="stats-card danger">
                <div class="stats-number text-danger">{{ $stats['rejected_requests'] }}</div>
                <div class="stats-label">Rejected</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="stats-card info">
                <div class="stats-number text-info">₨{{ number_format($stats['total_amount_approved'], 0) }}</div>
                <div class="stats-label">Total Approved</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="stats-card primary">
                <div class="stats-number text-primary">{{ $stats['this_month_requests'] }}</div>
                <div class="stats-label">This Month</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Deposit Requests
            </h5>
        </div>
        <div class="filter-body">
            <form method="GET" action="{{ route('ledger.index') }}" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                    <div class="col-md-3">
                        <label class="form-label">User</label>
                        <select name="user_id" class="form-select">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <div class="col-md-3">
                        <label class="form-label">Account</label>
                        <select name="account_name" class="form-select">
                            <option value="">All Accounts</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account }}" {{ request('account_name') == $account ? 'selected' : '' }}>
                                    {{ $account }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-3">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Amount From</label>
                        <input type="number" name="amount_from" class="form-control" placeholder="Min amount" value="{{ request('amount_from') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Amount To</label>
                        <input type="number" name="amount_to" class="form-control" placeholder="Max amount" value="{{ request('amount_to') }}">
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('ledger.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="ledger-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>User</th>
                        <th width="120">Amount</th>
                        <th width="150">Account</th>
                        <th width="100">Status</th>
                        <th width="150">Created</th>
                        <th width="150">Reviewed</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($depositRequests as $request)
                    <tr>
                        <td class="fw-bold text-primary">#{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($request->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $request->user->name ?? 'Unknown User' }}</div>
                                    <small class="text-muted">{{ $request->user->email ?? 'N/A' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="amount-display text-success">
                                ₨{{ number_format($request->requested_amount, 2) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $request->account_name }}</span>
                        </td>
                        <td>
                            <span class="status-badge status-{{ $request->status }}">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $request->created_at->format('M d, Y') }}</div>
                            <small class="text-muted">{{ $request->created_at->format('h:i A') }}</small>
                        </td>
                        <td>
                            @if($request->reviewed_at)
                                <div class="fw-semibold">{{ $request->reviewed_at->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $request->reviewed_at->format('h:i A') }}</small>
                                @if($request->reviewer)
                                    <br><small class="text-info">by {{ $request->reviewer->name }}</small>
                                @endif
                            @else
                                <span class="text-muted">Not reviewed</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('ledger.request-details', $request->id) }}" 
                               class="btn btn-outline-primary btn-action" 
                               title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if($request->deposit_slip)
                            <a href="{{ route('ledger.slip-image', $request->id) }}" 
                               class="btn btn-outline-info btn-action" 
                               title="View Slip">
                                <i class="fas fa-image"></i>
                            </a>
                            @endif
                            
                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                @if($request->status === 'pending')
                                <a href="{{ route('ledger.review', $request->id) }}" 
                                   class="btn btn-outline-success btn-action" 
                                   title="Review Request">
                                    <i class="fas fa-gavel"></i>
                                </a>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h5 class="fw-bold">No Deposit Requests Found</h5>
                                <p>No deposit requests match your current filters.</p>
                                @if(request()->hasAny(['status', 'user_id', 'account_name', 'date_from', 'date_to', 'amount_from', 'amount_to']))
                                    <a href="{{ route('ledger.index') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-times me-1"></i>Clear Filters
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($depositRequests->hasPages())
        <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
            <div class="pagination-info">
                <small class="text-muted">
                    Showing {{ $depositRequests->firstItem() }} to {{ $depositRequests->lastItem() }} 
                    of {{ $depositRequests->total() }} results
                </small>
            </div>
            <div class="pagination-wrapper">
                {{ $depositRequests->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Request Details Modal -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-receipt me-2"></i>Deposit Request Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="requestDetails">
                <!-- Request details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Deposit Slip Modal -->
<div class="modal fade" id="slipModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-image me-2"></i>Deposit Slip
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="slipContent">
                <!-- Slip image will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-gavel me-2"></i>Review Deposit Request
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="reviewForm">
                <div class="modal-body">
                    <input type="hidden" id="reviewRequestId">
                    <input type="hidden" id="reviewStatus">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        You are about to <span id="reviewAction"></span> this deposit request.
                    </div>
                    
                    <div class="mb-3" id="walletAmountGroup" style="display: none;">
                        <label for="walletAmount" class="form-label">Wallet Amount to Add *</label>
                        <input type="number" class="form-control" id="walletAmount" name="wallet_amount" 
                               step="0.01" min="0" placeholder="Enter amount to add to wallet">
                        <small class="text-muted">This amount will be added to the user's wallet if approved.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="adminNotes" class="form-label">Admin Notes</label>
                        <textarea class="form-control" id="adminNotes" name="admin_notes" rows="3" 
                                  placeholder="Add any notes about this review..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="reviewSubmitBtn">
                        <i class="fas fa-check me-2"></i>Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewRequest(id) {
    $.ajax({
        url: `/ledger/${id}`,
        method: 'GET',
        beforeSend: function() {
            $('#requestDetails').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading request details...</p>
                </div>
            `);
            $('#requestModal').modal('show');
        },
        success: function(response) {
            $('#requestDetails').html(response);
        },
        error: function() {
            $('#requestDetails').html(`
                <div class="text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h5>Error Loading Request</h5>
                    <p class="text-muted">There was an error loading the request details.</p>
                </div>
            `);
        }
    });
}

function viewSlip(id) {
    $('#slipContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading deposit slip...</p>
        </div>
    `);
    $('#slipModal').modal('show');
    
    const img = new Image();
    img.onload = function() {
        $('#slipContent').html(`<img src="/ledger/deposit-slip/${id}" class="img-fluid" alt="Deposit Slip">`);
    };
    img.onerror = function() {
        $('#slipContent').html(`
            <div class="text-center py-4">
                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                <h5>Image Not Available</h5>
                <p class="text-muted">The deposit slip image could not be loaded.</p>
            </div>
        `);
    };
    img.src = `/ledger/deposit-slip/${id}`;
}

function reviewRequest(id, status) {
    $('#reviewRequestId').val(id);
    $('#reviewStatus').val(status);
    $('#reviewAction').text(status);
    
    if (status === 'approved') {
        $('#walletAmountGroup').show();
        $('#walletAmount').prop('required', true);
        $('#reviewSubmitBtn').removeClass('btn-danger').addClass('btn-success');
    } else {
        $('#walletAmountGroup').hide();
        $('#walletAmount').prop('required', false);
        $('#reviewSubmitBtn').removeClass('btn-success').addClass('btn-danger');
    }
    
    $('#reviewModal').modal('show');
}

$('#reviewForm').on('submit', function(e) {
    e.preventDefault();
    
    const id = $('#reviewRequestId').val();
    const status = $('#reviewStatus').val();
    const walletAmount = $('#walletAmount').val();
    const adminNotes = $('#adminNotes').val();
    
    if (status === 'approved' && (!walletAmount || walletAmount <= 0)) {
        alert('Please enter a valid wallet amount for approval.');
        return;
    }
    
    $.ajax({
        url: `/admin/deposit-requests/${id}/review`,
        method: 'POST',
        data: {
            status: status,
            wallet_amount: walletAmount,
            admin_notes: adminNotes,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('#reviewSubmitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
        },
        success: function(response) {
            if (response.success) {
                $('#reviewModal').modal('hide');
                location.reload();
            } else {
                alert('Error: ' + (response.error || 'Unknown error occurred'));
            }
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.error || 'An error occurred while processing the request.';
            alert('Error: ' + message);
        },
        complete: function() {
            $('#reviewSubmitBtn').prop('disabled', false).html('<i class="fas fa-check me-2"></i>Confirm');
        }
    });
});

function exportLedger() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    window.open(`{{ route('ledger.export') }}?${params.toString()}`, '_blank');
}

// Auto-submit form when filters change
$('#filterForm select, #filterForm input').on('change', function() {
    // Add a small delay to prevent too many requests
    clearTimeout(window.filterTimeout);
    window.filterTimeout = setTimeout(function() {
        $('#filterForm').submit();
    }, 500);
});
</script>
@endsection
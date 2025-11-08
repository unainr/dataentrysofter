@extends('layouts.app')

@section('title', 'Wallet Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="page-header mb-4">
                <h1><i class="fas fa-wallet"></i> Wallet Details</h1>
                <div class="page-actions">
                    <a href="{{ route('wallet.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <button class="btn btn-success" onclick="exportTransactions()">
                        <i class="fas fa-download"></i> Export CSV
                    </button>
                    <!-- @if(!auth()->user()->isViewer())
                    <a href="{{ route('wallet.edit', $wallet) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Wallet
                    </a>
                    @if($wallet->is_active)
                    <button class="btn btn-danger" onclick="deactivateWallet()">
                        <i class="fas fa-ban"></i> Deactivate
                    </button>
                    @endif
                    @endif -->
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Overview Cards -->
    <div class="row mb-4">
        <!-- User Info Card -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> User Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $wallet->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $wallet->user->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Role:</strong></td>
                                    <td><span class="badge badge-info">{{ ucfirst($wallet->user->role) }}</span></td>
                                </tr>
                                <tr>
                                    <td><strong>User ID:</strong></td>
                                    <td><code>{{ $wallet->user->id }}</code></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wallet Info Card -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Wallet Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @if($wallet->is_active)
                                    <span class="badge badge-success badge-lg">Active</span>
                                @else
                                    <span class="badge badge-danger badge-lg">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Assigned By:</strong></td>
                            <td>{{ $wallet->assignedBy->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Assigned Date:</strong></td>
                            <td>{{ $wallet->assigned_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Wallet ID:</strong></td>
                            <td><code>{{ $wallet->id }}</code></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Balance Overview -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                    <h2>PKR {{ number_format($wallet->assigned_amount, 2) }}</h2>
                    <p class="mb-0">Assigned Amount</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-danger text-white">
                <div class="card-body">
                    <i class="fas fa-credit-card fa-3x mb-3"></i>
                    <h2>PKR {{ number_format($wallet->spent_amount, 2) }}</h2>
                    <p class="mb-0">Spent Amount</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <i class="fas fa-piggy-bank fa-3x mb-3"></i>
                    <h2>PKR {{ number_format($wallet->remaining_amount, 2) }}</h2>
                    <p class="mb-0">Remaining Balance</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Spending Progress -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Spending Progress</h5>
                </div>
                <div class="card-body">
                    @php
                        $spentPercentage = $wallet->assigned_amount > 0 ? ($wallet->spent_amount / $wallet->assigned_amount) * 100 : 0;
                    @endphp
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" 
                             style="width: {{ $spentPercentage }}%"
                             aria-valuemax="100">
                            {{ number_format($spentPercentage, 1) }}% Used
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <strong>Total Assigned:</strong><br>
                            PKR {{ number_format($wallet->assigned_amount, 2) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Amount Used:</strong><br>
                            PKR {{ number_format($wallet->spent_amount, 2) }} ({{ number_format($spentPercentage, 1) }}%)
                        </div>
                        <div class="col-md-4">
                            <strong>Available:</strong><br>
                            PKR {{ number_format($wallet->remaining_amount, 2) }} ({{ number_format(100 - $spentPercentage, 1) }}%)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Transaction History</h5>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $transactions->total() }} Total Transactions</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <!--<th>HBL Reference</th>-->
                                    <th>Date</th>
                                    <!--<th>Actions</th>-->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <code>{{ $transaction->transaction_id }}</code>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ $transaction->type === 'debit' ? 'text-danger' : 'text-success' }}">
                                            {{ $transaction->type === 'debit' ? '-' : '+' }}PKR {{ number_format($transaction->amount, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($transaction->type === 'debit')
                                            <span class="badge bg-danger">Payment</span>
                                        @else
                                            <span class="badge bg-success">Credit</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->description ?: 'No description' }}</td>
                                    <td>
                                        @switch($transaction->status)
                                            @case('success')
                                                <span class="badge bg-success">Success</span>
                                                @break
                                            @case('pending')
                                                <span class="badge bg-warning">Pending</span>
                                                @break
                                            @case('failed')
                                                <span class="badge badge-danger">Failed</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge badge-secondary">Cancelled</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <!--<td>-->
                                    <!--    @if($transaction->reference_number)-->
                                    <!--        <code>{{ $transaction->reference_number }}</code>-->
                                    <!--    @else-->
                                    <!--        <span class="text-muted">—</span>-->
                                    <!--    @endif-->
                                    <!--</td>-->
                                    <td>
                                        <span title="{{ $transaction->created_at->format('Y-m-d H:i:s') }}">
                                            {{ $transaction->created_at->format('M d, Y h:i A') }}
                                        </span>
                                    </td>
                                    <td>
                                        <!-- @if($transaction->status === 'success' && $transaction->type === 'debit')
                                        <button class="btn btn-sm btn-outline-warning" 
                                                onclick="refundTransaction({{ $transaction->id }})"
                                                title="Refund Transaction">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                        @endif -->
                                        <!--<button class="btn btn-sm btn-outline-info" -->
                                        <!--        onclick="viewTransactionDetails({{ $transaction->id }})"-->
                                        <!--        title="View Details">-->
                                        <!--    <i class="fas fa-eye"></i>-->
                                        <!--</button>-->
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $transactions->links() }}
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Transactions Found</h5>
                        <p class="text-muted">This wallet has no transaction history yet.</p>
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
                    <i class="fas fa-exclamation-triangle"></i> Deactivate Wallet
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-ban fa-4x text-danger mb-3"></i>
                    <h4>Are you sure?</h4>
                    <p>This will deactivate the wallet for <strong>{{ $wallet->user->name }}</strong>.</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> The user will not be able to make any payments after deactivation. 
                        Remaining balance: <strong>PKR {{ number_format($wallet->remaining_amount, 2) }}</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeactivate">
                    <i class="fas fa-ban"></i> Deactivate Wallet
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="transactionDetails">
                    <!-- Transaction details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Refund Confirmation Modal -->
<div class="modal fade" id="refundModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-undo"></i> Refund Transaction
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-undo fa-4x text-warning mb-3"></i>
                    <h4>Confirm Refund</h4>
                    <p>This will refund the transaction and add the amount back to the user's wallet.</p>
                    <div id="refundDetails"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmRefund">
                    <i class="fas fa-undo"></i> Process Refund
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .page-actions .btn {
        margin-left: 0.5rem;
    }
    .card {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border: none;
    }
    .badge-lg {
        font-size: 0.9em;
        padding: 0.5rem 0.75rem;
    }
    .progress {
        background-color: #e9ecef;
    }
    .progress-bar {
        background: linear-gradient(45deg, #dc3545, #fd7e14);
    }
    code {
        background-color: #f8f9fa;
        color: #e83e8c;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
    }
    .table th {
        border-top: none;
        font-weight: 600;
    }
    .card-tools {
        margin-left: auto;
    }
</style>
@endpush

@push('scripts')
<script>
let transactionToRefund = null;

function deactivateWallet() {
    $('#deactivateModal').modal('show');
}

function refundTransaction(transactionId) {
    // Find transaction data from the table
    const transactionRow = document.querySelector(`button[onclick="refundTransaction(${transactionId})"]`).closest('tr');
    const amount = transactionRow.cells[1].textContent.trim();
    const transactionIdText = transactionRow.cells[0].textContent.trim();
    
    document.getElementById('refundDetails').innerHTML = `
        <div class="alert alert-info">
            <strong>Transaction ID:</strong> ${transactionIdText}<br>
            <strong>Amount to Refund:</strong> ${amount}
        </div>
    `;
    
    transactionToRefund = transactionId;
    $('#refundModal').modal('show');
}

function viewTransactionDetails(transactionId) {
    document.getElementById('transactionDetails').innerHTML = `
        <div class="text-center">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2">Loading transaction details...</p>
        </div>
    `;
    
    $('#transactionModal').modal('show');
    
    // Here you would typically fetch transaction details via AJAX
    // For now, we'll show a placeholder
    setTimeout(() => {
        document.getElementById('transactionDetails').innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                Transaction details would be loaded here via AJAX call to fetch detailed HBL response and other metadata.
            </div>
        `;
    }, 1000);
}

// Deactivate wallet confirmation
document.getElementById('confirmDeactivate').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deactivating...';
    this.disabled = true;
    
    fetch(`/wallet/{{ $wallet->id }}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#deactivateModal').modal('hide');
            location.reload();
        } else {
            alert('Error: ' + data.message);
            this.innerHTML = '<i class="fas fa-ban"></i> Deactivate Wallet';
            this.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
        this.innerHTML = '<i class="fas fa-ban"></i> Deactivate Wallet';
        this.disabled = false;
    });
});

// Refund transaction confirmation
document.getElementById('confirmRefund').addEventListener('click', function() {
    if (!transactionToRefund) return;
    
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    this.disabled = true;
    
    fetch(`/transaction/${transactionToRefund}/refund`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#refundModal').modal('hide');
            alert('Transaction refunded successfully!');
            location.reload();
        } else {
            alert('Refund failed: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while processing refund');
    })
    .finally(() => {
        this.innerHTML = '<i class="fas fa-undo"></i> Process Refund';
        this.disabled = false;
        transactionToRefund = null;
    });
});

// Export transactions function
function exportTransactions() {
    // Create CSV content
    let csvContent = 'Transaction ID,Amount,Type,Description,Status,HBL Reference,Date\n';
    
    // Get all transaction rows from the table
    const rows = document.querySelectorAll('.table tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 7) { // Make sure we have enough columns
            const csvRow = [
                cells[0].textContent.trim().replace(/"/g, '""'), // Transaction ID
                cells[1].textContent.trim().replace(/"/g, '""'), // Amount
                cells[2].textContent.trim().replace(/"/g, '""'), // Type
                cells[3].textContent.trim().replace(/"/g, '""'), // Description
                cells[4].textContent.trim().replace(/"/g, '""'), // Status
                cells[5].textContent.trim().replace(/"/g, '""'), // HBL Reference
                cells[6].textContent.trim().replace(/"/g, '""')  // Date
            ];
            csvContent += csvRow.map(field => `"${field}"`).join(',') + '\n';
        }
    });
    
    // Download CSV
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `wallet_{{ $wallet->id }}_transactions_${new Date().toISOString().slice(0, 10)}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>
@endpush 
                             
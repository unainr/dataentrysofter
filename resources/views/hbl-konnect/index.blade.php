@extends('layouts.app')

@section('title', 'KraveMART Dashboard - KraveMART')

@section('styles')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
    }

    .company-badge {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 25px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .section-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        border: 1px solid #e3e6f0;
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .section-header {
        background: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        padding: 1.5rem;
    }

    .section-header h5 {
        margin: 0;
        color: #5a5c69;
        font-weight: 600;
    }

    .section-body {
        padding: 2rem;
    }

    .rider-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-top: 1rem;
        position: relative;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        animation: slideInUp 0.5s ease-out;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .rider-info-card .status-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.9);
        color: #1cc88a;
        border: none;
        border-radius: 25px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .amount-display {
        font-size: 2.5rem;
        font-weight: 800;
        text-shadow: 0 4px 8px rgba(0,0,0,0.3);
        background: linear-gradient(45deg, #fff, #f0f8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .rider-detail-item {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 10px;
        border-left: 4px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    .rider-detail-item:hover {
        background: rgba(255, 255, 255, 0.15);
        border-left-color: rgba(255, 255, 255, 0.6);
    }

    .rider-detail-label {
        font-size: 0.85rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .rider-detail-value {
        font-size: 1.1rem;
        font-weight: 600;
    }

    .company-tag {
        background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .btn-primary {
        background: linear-gradient(45deg, #667eea, #764ba2);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-success {
        background: linear-gradient(45deg, #1cc88a, #17a673);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 12px 24px;
    }

    .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(28, 200, 138, 0.3);
    }

    .filter-row {
        background: #f8f9fc;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
    }

    .table-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .table thead {
        background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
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

    .badge-modern {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .rider-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        margin-right: 12px;
    }

    .transaction-amount {
        font-size: 1.1rem;
        font-weight: 700;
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

    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .alert-modern {
        border: none;
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
    }

    .stats-row {
        margin-bottom: 2rem;
    }

    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border-left: 4px solid;
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .stats-card.primary { border-left-color: #667eea; }
    .stats-card.success { border-left-color: #1cc88a; }
    .stats-card.info { border-left-color: #36b9cc; }
    .stats-card.warning { border-left-color: #f6c23e; }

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

    /* Enhanced Date Range Styles */
    .date-range-container {
        position: relative;
    }

    .date-range-toggle {
        background: linear-gradient(45deg, #667eea, #764ba2);
        border: none;
        color: white;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .date-range-toggle:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .date-range-inputs {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e3e6f0;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        padding: 1rem;
        z-index: 1000;
        margin-top: 5px;
    }

    .date-range-inputs.show {
        display: block;
        animation: slideInDown 0.3s ease-out;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .date-input-group {
        margin-bottom: 1rem;
    }

    .date-input-group:last-child {
        margin-bottom: 0;
    }

    .date-input-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #5a5c69;
        margin-bottom: 0.5rem;
        display: block;
    }

    .date-range-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
        padding-top: 1rem;
        border-top: 1px solid #e3e6f0;
        margin-top: 1rem;
    }

    .date-range-clear-indicator {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 8px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .active-date-range-display {
        background: rgba(102, 126, 234, 0.1);
        border: 1px solid rgba(102, 126, 234, 0.3);
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 1rem;
        font-size: 0.9rem;
        color: #667eea;
        font-weight: 500;
    }

    .active-date-range-display i {
        margin-right: 8px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .date-range-inputs {
            position: fixed;
            top: 50%;
            left: 10px;
            right: 10px;
            transform: translateY(-50%);
        }
    }

    /* Modal positioning fixes */
    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    .modal-dialog {
        margin: 1.75rem auto;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .modal-header {
        border-bottom: 1px solid #e3e6f0;
        border-radius: 15px 15px 0 0;
        background: #f8f9fc;
    }

    .modal-body {
        padding: 2rem;
    }

    /* Loading modal specific styles */
    #loadingModal .modal-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    /* Transaction modal specific styles */
    #transactionModal .modal-content {
        max-height: 90vh;
        overflow-y: auto;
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
    <div class="container">
        <div class="company-badge">
            <i class="fas fa-building me-2"></i>KraveMART
        </div>
        <h1 class="display-6 fw-bold mb-2">KraveMART Dashboard</h1>
        <p class="lead mb-0 opacity-90">Rider Payment Management System</p>
    </div>
</div>

<div class="container">
    <!-- Quick Stats -->
    <div class="row stats-row">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card primary">
                <div class="stats-number text-primary">{{ $totalTransactions ?? 0 }}</div>
                <div class="stats-label">Total Transactions</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card success">
                <div class="stats-number text-success">₨{{ number_format($totalAmount ?? 0, 0) }}</div>
                <div class="stats-label">
                    @if(request('dateFilter') == 'today')
                        Today's Total Amount
                    @elseif(request('dateFilter') == 'week')
                        This Week's Total Amount
                    @elseif(request('dateFilter') == 'month')
                        This Month's Total Amount
                    @elseif(request('from_date') && request('to_date'))
                        Custom Range Total Amount
                    @elseif(request()->hasAny(['statusFilter', 'searchRider', 'dateFilter', 'from_date', 'to_date']))
                        Filtered Total Amount
                    @else
                        Today's Total Amount
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card info">
                <div class="stats-number text-info">{{ $todayTransactions ?? 0 }}</div>
                <div class="stats-label">Today's Count</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card warning">
                <div class="stats-number text-warning">{{ $activeRiders ?? 0 }}</div>
                <div class="stats-label">Active Riders</div>
            </div>
        </div>
    </div>

    <!-- Payment Form Section -->
    <div class="section-card">
        <div class="section-header">
            <h5><i class="fas fa-wallet me-2 text-primary"></i>New Payment Transaction</h5>
        </div>
        <div class="section-body">
            <form id="hblForm">
                @csrf
                <input type="hidden" name="company" value="KraveMART">
                
                <div class="row">
                    <div class="col-md-4">
                        <label for="rider_id" class="form-label fw-bold">Rider ID *</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="rider_id" name="rider_id" 
                                   placeholder="Enter rider ID" required>
                            <button class="btn btn-primary" type="button" id="fetchRiderBtn">
                                <i class="fas fa-search"></i> Fetch
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="deduct_amount" class="form-label fw-bold">
                            @if(auth()->user()->isSuperAdmin())
                                Transaction Amount *
                            @else
                                Deduction Amount *
                            @endif
                        </label>
                        <div class="input-group mb-3">
                            <span class="input-group-text">₨</span>
                            <input type="number" class="form-control" id="deduct_amount" name="deduct_amount" 
                                   step="0.01" 
                                   @if(auth()->user()->isSuperAdmin())
                                       min="-999999.99" max="999999.99" placeholder="Enter amount (+ or -)"
                                   @else
                                       min="0.01" max="999999.99" placeholder="Enter exact amount"
                                   @endif
                                   required disabled>
                        </div>
                        <small class="@if(auth()->user()->isSuperAdmin()) text-info @else text-warning @endif">
                            <i class="fas fa-info-circle me-1"></i>
                            @if(auth()->user()->isSuperAdmin())
                                Positive = Deduct from rider, Negative = Add to rider
                            @else
                                Credits will be deducted equal to the amount you enter
                            @endif
                        </small>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100 mb-3" id="deductBtn" disabled>
                            <i class="fas fa-minus-circle me-2"></i>Process Deduction
                        </button>
                    </div>
                </div>

                <!-- Hidden fields -->
                <input type="hidden" id="rider_name" name="rider_name">
                <input type="hidden" id="city" name="city">
                <input type="hidden" id="current_amount" name="current_amount">

                <!-- Rider Details Display -->
                <div id="riderDetails" style="display: none;">
                    <div class="rider-info-card">
                        <div class="status-badge" id="statusBadge">Active</div>
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div id="riderInfo"></div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="amount-display" id="balanceDisplay">₨0.00</div>
                                <small class="opacity-75">Available Balance</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Enhanced Filters Section -->
    <div class="  border-0">
  <!-- Header -->
  <div class="card-header bg-light d-flex align-items-center">
    <i class="fas fa-filter text-info me-2"></i>
    <h6 class="mb-0 fw-bold">Transaction Filters</h6>
  </div>

  <!-- Body -->
  <div class="card-body">
    <div class="row g-3">

      <!-- Status -->
      <div class="col-md-3">
        <label class="form-label fw-bold small">Status</label>
        <select class="form-select form-select-sm" id="statusFilter">
          <option value="">All Status</option>
          <option value="success" {{ request('statusFilter') == 'success' ? 'selected' : '' }}>Success</option>
          <option value="pending" {{ request('statusFilter') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="failed" {{ request('statusFilter') == 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
      </div>

      <!-- Quick Date -->
      <div class="col-md-3">
        <label class="form-label fw-bold small">Quick Date Range</label>
        <select class="form-select form-select-sm" id="dateFilter">
          <option value="">All Time</option>
          <option value="today" {{ request('dateFilter') == 'today' ? 'selected' : '' }}>Today</option>
          <option value="week" {{ request('dateFilter') == 'week' ? 'selected' : '' }}>This Week</option>
          <option value="month" {{ request('dateFilter') == 'month' ? 'selected' : '' }}>This Month</option>
          <option value="custom" {{ request('dateFilter') == 'custom' ? 'selected' : '' }}>Custom Range</option>
        </select>
      </div>

      <!-- Custom Date -->
      <div class="col-md-4">
        <label class="form-label fw-bold small">Custom Date Range</label>
        <div class="date-range-container border rounded p-2 bg-light">
          <button type="button" class="btn btn-outline-secondary btn-sm w-100 mb-2 text-start" id="dateRangeToggle">
            <i class="fas fa-calendar-alt me-2"></i>Select Date Range
            <span id="dateRangeClearIndicator" class="ms-2 text-success" style="display: none;">
              <i class="fas fa-check"></i>
            </span>
          </button>

          <div class="date-range-inputs" id="dateRangeInputs">
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label small">
                  <i class="fas fa-play me-1 text-success"></i>From
                </label>
                <input type="date" class="form-control form-control-sm" id="fromDate" value="{{ request('from_date') }}">
              </div>
              <div class="col-6">
                <label class="form-label small">
                  <i class="fas fa-stop me-1 text-danger"></i>To
                </label>
                <input type="date" class="form-control form-control-sm" id="toDate" value="{{ request('to_date') }}">
              </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="clearDateRange">
                <i class="fas fa-times me-1"></i>Clear
              </button>
              <button type="button" class="btn btn-primary btn-sm" id="applyDateRange">
                <i class="fas fa-check me-1"></i>Apply
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Search Rider -->
      <div class="col-md-2">
        <label class="form-label fw-bold small">Search Rider</label>
        <input type="text" class="form-control form-control-sm" id="searchRider" placeholder="Search by ID/Name" value="{{ request('searchRider') }}">
      </div>

      <!-- Clear All -->
      <div class="col-md-1 d-flex align-items-end">
        <button class="btn btn-outline-secondary btn-sm w-100" onclick="clearAllFilters()" title="Clear All Filters">
          <i class="fas fa-broom"></i>
        </button>
      </div>
    </div>
    
    
  
</div>


    <!-- Transactions Table Section -->
    <div class="section-card">
        <div class="section-header d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-history me-2 text-success"></i>KraveMART Transaction History</h5>
            <div>
                <button class="btn btn-outline-primary btn-sm me-2" onclick="exportTransactions()">
                    <i class="fas fa-download me-1"></i>Export
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
                    <i class="fas fa-sync-alt me-1"></i>Refresh
                </button>
            </div>
        </div>
        <div class="section-body p-0">
            <div class="table-container">
                <table class="table table-hover mb-0" id="transactionsTable">
                    <thead>
                        <tr>
                            <th width="80">#</th>
                            <th>Rider Details</th>
                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                <th width="120" class="text-center">Created By</th>
                            @endif
                            <th width="120" class="text-center">Company</th>
                            <th width="150" class="text-center">Amount</th>
                            <th width="120" class="text-center">Status</th>
                            <th width="180" class="text-center">Date & Time</th>
                            <th width="100" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr data-status="{{ $transaction->transaction_status }}" 
                            data-rider="{{ $transaction->rider_id }}" 
                            data-date="{{ $transaction->created_at->format('Y-m-d') }}"
                            data-company="KraveMART">
                            <td class="fw-bold text-primary">#{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rider-avatar">
                                        {{ substr($transaction->rider_id, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $transaction->rider_id }}</div>
                                        <small class="text-muted">{{ $transaction->rider_name ?? 'N/A' }}</small><br>
                                        <small class="text-info">
                                            <i class="fas fa-map-marker-alt me-1"></i>{{ $transaction->city ?? 'N/A' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                <td class="text-center">
                                    @if($transaction->user)
                                        <div class="fw-bold text-primary">{{ $transaction->user->name }}</div>
                                        <small class="text-muted">{{ ucfirst($transaction->user->role) }}</small>
                                    @else
                                        <small class="text-muted">Unknown</small>
                                    @endif
                                </td>
                            @endif
                            <td class="text-center">
                                <span class="company-tag">KraveMART</span>
                            </td>
                            <td class="text-center">
                                @php
                                    $amount = $transaction->deducted_amount;
                                    $isNegative = $amount < 0;
                                    $displayAmount = abs($amount);
                                    $amountClass = $isNegative ? 'text-success' : 'text-danger';
                                    $amountPrefix = $isNegative ? '+' : '-';
                                @endphp
                                <div class="transaction-amount {{ $amountClass }}">{{ $amountPrefix }}₨{{ number_format($displayAmount, 2) }}</div>
                                @if($isNegative)
                                    <small class="text-info">Credit Added</small>
                                @else
                                    <small class="text-muted">Deducted</small>
                                @endif
                                @if($transaction->remaining_amount !== null)
                                    <br><small class="text-success">Balance: ₨{{ number_format($transaction->remaining_amount, 2) }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $statusClass = $transaction->transaction_status == 'success' ? 'success' : 
                                                 ($transaction->transaction_status == 'pending' ? 'warning' : 'danger');
                                    $statusIcon = $transaction->transaction_status == 'success' ? 'check' : 
                                                ($transaction->transaction_status == 'pending' ? 'clock' : 'times');
                                @endphp
                                <span class="badge badge-modern bg-{{ $statusClass }} text-white">
                                    <i class="fas fa-{{ $statusIcon }} me-1"></i>{{ ucfirst($transaction->transaction_status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="fw-semibold">{{ $transaction->created_at->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $transaction->created_at->format('h:i A') }}</small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('hbl-konnect.transaction.show', $transaction->id) }}" 
                                   class="btn btn-outline-primary btn-sm" 
                                   title="View Details">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyState">
                            <td colspan="{{ (auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? '8' : '7' }}">
                                <div class="empty-state">
                                    <i class="fas fa-clipboard-list"></i>
                                    <h5 class="fw-bold">No Transactions Found</h5>
                                    <p>No KraveMART transactions to display. Start by creating a new transaction above.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Enhanced Pagination -->
            @if($transactions->hasPages())
            <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
                <div class="pagination-info">
                    <small class="text-muted">
                        Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} 
                        of {{ $transactions->total() }} results
                    </small>
                </div>
                <div class="pagination-wrapper">
                    {{ $transactions->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transactionModalLabel"><i class="fas fa-receipt me-2"></i>Transaction Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="transactionDetails">
                <!-- Transaction details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" aria-labelledby="loadingModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="loading-spinner mb-3"></div>
                <h6 id="loadingText">Processing request...</h6>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    let riderData = {};
    let customDateRange = null;

    // Show/hide loading modal
    function showLoading(text = 'Processing request...') {
        $('#loadingText').text(text);
        $('#loadingModal').modal('show');
    }

    function hideLoading() {
        $('#loadingModal').modal('hide');
    }

    // Enhanced Date Range Functionality
    $('#dateRangeToggle').click(function(e) {
        e.stopPropagation();
        $('#dateRangeInputs').toggleClass('show');
    });

    // Close date range picker when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.date-range-container').length) {
            $('#dateRangeInputs').removeClass('show');
        }
    });

    // Apply custom date range
    $('#applyDateRange').click(function() {
        const fromDate = $('#fromDate').val();
        const toDate = $('#toDate').val();
        
        if (!fromDate || !toDate) {
            showAlert('Please select both from and to dates', 'warning');
            return;
        }
        
        if (new Date(fromDate) > new Date(toDate)) {
            showAlert('From date cannot be later than to date', 'warning');
            return;
        }
        
        customDateRange = { from: fromDate, to: toDate };
        updateDateRangeDisplay();
        $('#dateRangeInputs').removeClass('show');
        $('#dateFilter').val(''); // Clear quick filter
        
        // Navigate to server with custom date range parameters
        showAlert('Loading filtered data...', 'info');
        setTimeout(() => {
            window.location.href = `?from_date=${fromDate}&to_date=${toDate}`;
        }, 300);
    });

    // Clear custom date range
    $('#clearDateRange').click(function() {
        clearCustomDateRange();
    });

    // Handle quick date filter change
    $('#dateFilter').on('change', function() {
        const value = $(this).val();
        console.log('Date filter dropdown changed to:', value);
        
        if (value === 'custom') {
            $('#dateRangeToggle').click();
        } else {
            clearCustomDateRange();
            // Directly navigate to URL with filter parameter (same as test buttons)
            if (value) {
                showAlert('Loading filtered data...', 'info');
                setTimeout(() => {
                    window.location.href = `?dateFilter=${value}`;
                }, 300);
            } else {
                window.location.href = window.location.pathname;
            }
        }
    });

    function updateDateRangeDisplay() {
        if (customDateRange) {
            const fromFormatted = new Date(customDateRange.from).toLocaleDateString('en-GB');
            const toFormatted = new Date(customDateRange.to).toLocaleDateString('en-GB');
            $('#activeDateRangeText').text(`${fromFormatted} to ${toFormatted}`);
            $('#activeDateRangeDisplay').show();
            $('#dateRangeClearIndicator').show();
            $('#dateRangeToggle').html(`
                <i class="fas fa-calendar-check me-2"></i>Date Range Active
                <span class="date-range-clear-indicator">
                    <i class="fas fa-check"></i>
                </span>
            `);
        }
    }

    function clearCustomDateRange() {
        customDateRange = null;
        $('#fromDate, #toDate').val('');
        $('#activeDateRangeDisplay').hide();
        $('#dateRangeClearIndicator').hide();
        $('#dateRangeToggle').html('<i class="fas fa-calendar-alt me-2"></i>Select Date Range');
        $('#dateRangeInputs').removeClass('show');
        filterTransactions();
    }

    // Fetch rider details
    $('#fetchRiderBtn').click(function() {
        const riderId = $('#rider_id').val().trim();
        
        if (!riderId) {
            showAlert('Please enter a rider ID', 'warning');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="loading-spinner me-2"></i>Loading...');
        showLoading('Fetching rider details...');

        $.ajax({
            url: '{{ route("hbl-konnect.get-rider-details") }}',
            method: 'POST',
            data: {
                rider_id: riderId,
                company: 'KraveMART',
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                hideLoading();
                
                if (response.success) {
                    riderData = response.data;
                    displayRiderInfo(riderData);
                    $('#deduct_amount').prop('disabled', false);
                    $('#deductBtn').prop('disabled', false);
                    showAlert('Rider details fetched successfully', 'success');
                } else {
                    showAlert(response.message || 'Failed to fetch rider details', 'danger');
                    hideRiderDetails();
                }
            },
            error: function(xhr) {
                hideLoading();
                showAlert('Error fetching rider details', 'danger');
                hideRiderDetails();
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-search"></i> Fetch');
            }
        });
    });

    // Handle form submission
    $('#hblForm').submit(function(e) {
        e.preventDefault();
        
        if (!validateForm()) return;
        
        const formData = {
            rider_id: $('#rider_id').val(),
            deduct_amount: $('#deduct_amount').val(),
            rider_name: $('#rider_name').val(),
            city: $('#city').val(),
            current_amount: $('#current_amount').val(),
            company: 'KraveMART',
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        const btn = $('#deductBtn');
        btn.prop('disabled', true).html('<i class="loading-spinner me-2"></i>Processing...');
        showLoading('Processing payment...');

        $.ajax({
            url: '{{ route("hbl-konnect.deduct-amount") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                hideLoading();
                
                if (response.success) {
                    showAlert('Payment processed successfully!', 'success');
                    resetForm();
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showAlert(response.message || 'Payment processing failed', 'danger');
                }
            },
            error: function(xhr) {
                hideLoading();
                
                // Handle insufficient credits error specifically
                if (xhr.status === 403 && xhr.responseJSON) {
                    const response = xhr.responseJSON;
                    if (response.insufficient_credits) {
                        // Show bootstrap alert for insufficient credits
                        showInsufficientCreditsAlert(response.available_balance, response.required_amount);
                        return;
                    }
                }
                
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    Object.keys(errors).forEach(key => {
                        showAlert(errors[key][0], 'danger');
                    });
                } else {
                    const message = xhr.responseJSON?.message || 'Error processing payment';
                    showAlert(message, 'danger');
                }
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-minus-circle me-2"></i>Process Deduction');
            }
        });
    });

    // Enhanced filter functionality - Remove the automatic trigger to avoid conflicts
    $('#statusFilter, #searchRider').on('change keyup', function() {
        // Only do client-side filtering for these
        filterTransactions();
        
        // Trigger server-side reload after a short delay
        clearTimeout(window.filterTimeout);
        window.filterTimeout = setTimeout(() => {
            updateBackendFilters();
        }, 300);
    });
    
    // Handle date filter separately with immediate server reload
    $('#dateFilter').on('change', function() {
        console.log('Date filter changed to:', $(this).val());
        updateBackendFilters();
    });
    
    // Function to update backend with current filter state
    function updateBackendFilters() {
        const filters = {
            statusFilter: $('#statusFilter').val(),
            searchRider: $('#searchRider').val(),
            dateFilter: $('#dateFilter').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };
        
        // Add custom date range if active
        if (customDateRange) {
            filters.from_date = customDateRange.from;
            filters.to_date = customDateRange.to;
            filters.date_range = 'custom';
        }
        
        // Check if there are active filters
        const hasActiveFilters = filters.statusFilter || filters.searchRider || filters.dateFilter || customDateRange;
        
        // Always update URL with current filter state
        const url = new URL(window.location);
        Object.keys(filters).forEach(key => {
            if (filters[key] && key !== '_token') {
                url.searchParams.set(key, filters[key]);
            } else if (key !== '_token') {
                url.searchParams.delete(key);
            }
        });
        
        // If there are active filters, reload the page to get server-side filtered data
        if (hasActiveFilters) {
            // Show loading indicator
            showAlert('Loading filtered data...', 'info');
            
            // Reload page with filters to get historical data from server
            setTimeout(() => {
                window.location.href = url.toString();
            }, 300);
        } else {
            // No filters active, just update URL and stay on current page
            window.history.replaceState({}, '', url);
        }
    }

    function displayRiderInfo(data) {
        const currentAmount = parseFloat(data.current_amount || 0);
        const info = `
            <div class="row">
                <div class="col-md-8">
                    <div class="rider-detail-item">
                        <div class="rider-detail-label">
                            <i class="fas fa-user me-2"></i>Full Name
                        </div>
                        <div class="rider-detail-value">${data.rider_name || 'N/A'}</div>
                    </div>
                    
                    <div class="rider-detail-item">
                        <div class="rider-detail-label">
                            <i class="fas fa-map-marker-alt me-2"></i>City
                        </div>
                        <div class="rider-detail-value">${data.city || 'N/A'}</div>
                    </div>
                    
                    <div class="rider-detail-item">
                        <div class="rider-detail-label">
                            <i class="fas fa-building me-2"></i>Company
                        </div>
                        <div class="rider-detail-value">
                            <span class="company-tag">KraveMART</span>
                        </div>
                    </div>
                    
                    <div class="rider-detail-item">
                        <div class="rider-detail-label">
                            <i class="fas fa-id-badge me-2"></i>Rider ID
                        </div>
                        <div class="rider-detail-value">${$('#rider_id').val()}</div>
                    </div>
                </div>
                <div class="col-md-4 text-center d-flex flex-column justify-content-center">
                    <div class="amount-display">₨${currentAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}</div>
                    <div class="mt-2 opacity-90">
                        <i class="fas fa-wallet me-2"></i>Available Balance
                    </div>
                    <div class="mt-3">
                        <small class="opacity-75">
                            <i class="fas fa-info-circle me-1"></i>
                            You can deduct any amount
                        </small>
                    </div>
                </div>
            </div>
        `;
        
        $('#riderInfo').html(info);
        $('#statusBadge').html('<i class="fas fa-check-circle me-2"></i>Active Rider');
        $('#rider_name').val(data.rider_name || '');
        $('#city').val(data.city || '');
        $('#current_amount').val(currentAmount);
        $('#deduct_amount').removeAttr('max'); // Remove max restriction
        $('#riderDetails').slideDown(400);
    }

    function hideRiderDetails() {
        $('#riderDetails').slideUp();
        $('#deduct_amount').prop('disabled', true);
        $('#deductBtn').prop('disabled', true);
    }

    function validateForm() {
        const deductAmount = parseFloat($('#deduct_amount').val());
        const isSuperAdmin = {{ auth()->user()->isSuperAdmin() ? 'true' : 'false' }};
        
        // For superadmin, allow negative amounts (but not zero)
        if (isSuperAdmin) {
            if (deductAmount === 0) {
                showAlert('Amount cannot be zero', 'danger');
                return false;
            }
        } else {
            // For regular users and admins, only positive amounts
            if (deductAmount <= 0) {
                showAlert('Deduction amount must be greater than 0', 'danger');
                return false;
            }
        }

        // No confirmation alert - directly proceed
        return true;
    }

    function resetForm() {
        $('#hblForm')[0].reset();
        hideRiderDetails();
        riderData = {};
    }

    // Enhanced filter function with custom date range support
    function filterTransactions() {
        const statusFilter = $('#statusFilter').val();
        const searchRider = $('#searchRider').val().toLowerCase();
        const dateFilter = $('#dateFilter').val();
        
        let visibleCount = 0;
        
        $('#transactionsTable tbody tr').each(function() {
            if ($(this).attr('id') === 'emptyState') return;
            
            const row = $(this);
            const status = row.data('status');
            const riderId = row.data('rider').toString().toLowerCase();
            const riderName = row.find('td:nth-child(2)').text().toLowerCase();
            const rowDate = new Date(row.data('date'));
            const today = new Date();
            
            let showRow = true;
            
            // Status filter
            if (statusFilter && status !== statusFilter) {
                showRow = false;
            }
            
            // Search filter
            if (searchRider && !riderId.includes(searchRider) && !riderName.includes(searchRider)) {
                showRow = false;
            }
            
            // Date filter (enhanced with custom range)
            if (customDateRange) {
                const fromDate = new Date(customDateRange.from);
                const toDate = new Date(customDateRange.to);
                toDate.setHours(23, 59, 59, 999); // End of day
                
                if (rowDate < fromDate || rowDate > toDate) {
                    showRow = false;
                }
            } else if (dateFilter) {
                switch (dateFilter) {
                    case 'today':
                        if (rowDate.toDateString() !== today.toDateString()) {
                            showRow = false;
                        }
                        break;
                    case 'week':
                        const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                        if (rowDate < weekAgo) {
                            showRow = false;
                        }
                        break;
                    case 'month':
                        if (rowDate.getMonth() !== today.getMonth() || rowDate.getFullYear() !== today.getFullYear()) {
                            showRow = false;
                        }
                        break;
                }
            }
            
            row.toggle(showRow);
            if (showRow) visibleCount++;
        });
        
        // Show/hide no results message
        $('#noResultsRow').remove();
        if (visibleCount === 0 && $('#emptyState').length === 0) {
            const colspanCount = {{ (auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? '8' : '7' }};
            $('#transactionsTable tbody').append(`
                <tr id="noResultsRow">
                    <td colspan="${colspanCount}">
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h5 class="fw-bold">No Results Found</h5>
                            <p>No transactions match your current filters.</p>
                            <button class="btn btn-outline-primary" onclick="clearAllFilters()">Clear All Filters</button>
                        </div>
                    </td>
                </tr>
            `);
        }
    }

    function showAlert(message, type) {
        const alertClass = `alert-${type}`;
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show alert-modern position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('body').append(alertHtml);
        
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    }

    // Special alert for insufficient credits with better styling
    function showInsufficientCreditsAlert(availableBalance, requiredAmount) {
        const alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 400px; border-radius: 15px; box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3);" role="alert">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger me-3"></i>
                    <div>
                        <h5 class="mb-1 fw-bold">Insufficient Credits!</h5>
                        <p class="mb-0">You don't have enough credits to perform this transaction.</p>
                    </div>
                </div>
                <hr class="my-2">
                <div class="row text-center">
                    <div class="col-6">
                        <small class="text-muted d-block">Available Balance</small>
                        <strong class="text-success">₨${parseFloat(availableBalance).toLocaleString('en-PK', {minimumFractionDigits: 2})}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Required Amount</small>
                        <strong class="text-danger">₨${parseFloat(requiredAmount).toLocaleString('en-PK', {minimumFractionDigits: 2})}</strong>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <a href="/deposit-request/create" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Add Credits
                    </a>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('body').append(alertHtml);
        
        // Auto-hide after 10 seconds for insufficient credits alert
        setTimeout(function() {
            $('.alert').alert('close');
        }, 10000);
    }

    // Initialize date range display if URL parameters exist
    const urlParams = new URLSearchParams(window.location.search);
    const fromDateParam = urlParams.get('from_date');
    const toDateParam = urlParams.get('to_date');
    
    if (fromDateParam && toDateParam) {
        customDateRange = { from: fromDateParam, to: toDateParam };
        updateDateRangeDisplay();
        console.log('Initialized custom date range from URL:', customDateRange);
    }

    // Make functions global
    window.resetForm = resetForm;
    window.showAlert = showAlert;
    window.showInsufficientCreditsAlert = showInsufficientCreditsAlert;
    window.clearCustomDateRange = clearCustomDateRange;
});

// Enhanced clear all filters function
function clearAllFilters() {
    $('#statusFilter, #dateFilter, #searchRider').val('');
    clearCustomDateRange();
    $('#noResultsRow').remove();
    $('#transactionsTable tbody tr').show();
}

function viewTransaction(id) {
    $.ajax({
        url: `/hbl-konnect/transaction/${id}`,
        method: 'GET',
        beforeSend: function() {
            $('#transactionDetails').html(`
                <div class="text-center py-4">
                    <div class="loading-spinner mb-3"></div>
                    <p>Loading transaction details...</p>
                </div>
            `);
            $('#transactionModal').modal('show');
        },
        success: function(response) {
            if (response.success) {
                const t = response.transaction;
                const paymentResponse = t.payment_response || {};
                const currentAmount = parseFloat(t.current_amount || 0);
                const deductedAmount = parseFloat(t.deducted_amount);
                const remainingAmount = parseFloat(t.remaining_amount || 0);
                
                const details = `
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2 text-primary"></i>Transaction Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <table class="table table-sm table-borderless">
                                                <tr><td><strong>Transaction ID:</strong></td><td>#${String(t.id).padStart(4, '0')}</td></tr>
                                                <tr><td><strong>Rider ID:</strong></td><td>${t.rider_id}</td></tr>
                                                <tr><td><strong>Rider Name:</strong></td><td>${t.rider_name || 'N/A'}</td></tr>
                                                <tr><td><strong>City:</strong></td><td>${t.city || 'N/A'}</td></tr>
                                                <tr><td><strong>Company:</strong></td><td><span class="badge bg-primary">KraveMART</span></td></tr>
                                            </table>
                                        </div>
                                        <div class="col-6">
                                            <table class="table table-sm table-borderless">
                                                <tr><td><strong>Status:</strong></td><td><span class="badge bg-${t.transaction_status === 'success' ? 'success' : (t.transaction_status === 'pending' ? 'warning' : 'danger')}">${t.transaction_status.toUpperCase()}</span></td></tr>
                                                <tr><td><strong>Date:</strong></td><td>${new Date(t.created_at).toLocaleDateString()}</td></tr>
                                                <tr><td><strong>Time:</strong></td><td>${new Date(t.created_at).toLocaleTimeString()}</td></tr>
                                                <tr><td><strong>Reference:</strong></td><td class="font-monospace small">${t.reference_id || 'N/A'}</td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-code me-2 text-success"></i>API Response</h6>
                                </div>
                                <div class="card-body">
                                    <div class="bg-dark text-light p-3 rounded" style="max-height: 200px; overflow-y: auto;">
                                        <pre class="mb-0 small">${JSON.stringify(paymentResponse, null, 2)}</pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-calculator me-2 text-info"></i>Payment Summary</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <div class="h4 text-primary mb-1">₨${currentAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}</div>
                                        <small class="text-muted">Original Balance</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <i class="fas fa-minus text-danger"></i>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="h4 text-danger mb-1">₨${deductedAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}</div>
                                        <small class="text-muted">Amount Deducted</small>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="mb-3">
                                        <div class="h4 text-success mb-1">₨${remainingAmount.toLocaleString('en-PK', {minimumFractionDigits: 2})}</div>
                                        <small class="text-muted">Remaining Balance</small>
                                    </div>

                                    <div class="d-grid gap-2 mt-4">
                                        <button class="btn btn-outline-primary btn-sm" onclick="printReceipt(${t.id})">
                                            <i class="fas fa-print me-1"></i>Print Receipt
                                        </button>
                                        <button class="btn btn-outline-success btn-sm" onclick="downloadPDF(${t.id})">
                                            <i class="fas fa-download me-1"></i>Download PDF
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $('#transactionDetails').html(details);
            } else {
                $('#transactionDetails').html(`
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h5>Transaction Not Found</h5>
                        <p class="text-muted">The requested transaction could not be found.</p>
                    </div>
                `);
            }
        },
        error: function() {
            $('#transactionDetails').html(`
                <div class="text-center py-4">
                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                    <h5>Error Loading Transaction</h5>
                    <p class="text-muted">There was an error loading the transaction details.</p>
                </div>
            `);
        }
    });
}

function printReceipt(id) {
    window.open(`/hbl-konnect/transaction/${id}/receipt`, '_blank');
}

function downloadPDF(id) {
    window.open(`/hbl-konnect/transaction/${id}/pdf`, '_blank');
}

function exportTransactions() {
    // Get current URL parameters to maintain the same filters for export
    const urlParams = new URLSearchParams(window.location.search);
    
    const filters = {
        statusFilter: urlParams.get('statusFilter') || $('#statusFilter').val(),
        searchRider: urlParams.get('searchRider') || $('#searchRider').val(),
        dateFilter: urlParams.get('dateFilter') || $('#dateFilter').val(),
        from_date: urlParams.get('from_date'),
        to_date: urlParams.get('to_date'),
        date_range: urlParams.get('date_range'),
        company: 'KraveMART'
    };
    
    // Add custom date range if active (from JavaScript variables)
    if (window.customDateRange) {
        filters.from_date = customDateRange.from;
        filters.to_date = customDateRange.to;
        filters.date_range = 'custom';
    }
    
    // If we have from_date and to_date in URL, make sure date_range is set
    if (filters.from_date && filters.to_date && !filters.date_range) {
        filters.date_range = 'custom';
    }
    
    // Clean up empty parameters
    Object.keys(filters).forEach(key => {
        if (!filters[key]) {
            delete filters[key];
        }
    });
    
    console.log('Export filters:', filters); // Debug log
    
    const queryString = new URLSearchParams(filters).toString();
    window.open(`/hbl-konnect/export?${queryString}`, '_blank');
}
</script>
@endsection
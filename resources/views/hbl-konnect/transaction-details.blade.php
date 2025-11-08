@extends('layouts.app')

@section('title', 'Transaction Details - KraveMART')

@section('styles')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-attachment: fixed;
        min-height: 100vh;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.15);
    }

    .page-header {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
    }

    .transaction-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
        border-top: 4px solid;
        border-image: linear-gradient(90deg, #667eea, #764ba2) 1;
        position: relative;
        overflow: hidden;
    }

    .transaction-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .transaction-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .transaction-id {
        font-size: 2.5rem;
        font-weight: 900;
        color: #2d3748;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .status-badge {
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        animation: glow 2s ease-in-out infinite alternate;
    }

    @keyframes glow {
        from { box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); }
        to { box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2); }
    }

    .status-success {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .status-pending {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
    }

    .status-failed {
        background: linear-gradient(135deg, #f56565, #e53e3e);
        color: white;
    }

    .amount-display {
        font-size: 3rem;
        font-weight: 900;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .info-card {
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        border-radius: 16px;
        padding: 1.5rem;
        border-left: 5px solid #667eea;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
        border-left-color: #764ba2;
    }

    .info-card:hover::before {
        opacity: 1;
    }

    .info-label {
        font-size: 0.85rem;
        color: #718096;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .info-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d3748;
        position: relative;
        z-index: 1;
    }

    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
        border-radius: 2px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-left: 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .timeline-item:hover {
        transform: translateX(10px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -1.75rem;
        top: 1.5rem;
        width: 16px;
        height: 16px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #667eea;
        animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    @keyframes ping {
        75%, 100% {
            transform: scale(1.1);
            opacity: 0;
        }
    }

    .breadcrumb-glass {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-glass {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-glass:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .stat-item:last-child {
        border-bottom: none;
    }

    .company-badge {
        background: linear-gradient(135deg, #e53e3e, #c53030);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(229, 62, 62, 0.3);
    }

    .rider-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin: 0 auto 1rem;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }

    .rider-avatar:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .transaction-id {
            font-size: 2rem;
        }
        
        .amount-display {
            font-size: 2.5rem;
        }
        
        .transaction-header {
            padding: 2rem;
        }
        
        .glass-card {
            margin-bottom: 1.5rem;
        }
    }

    /* Smooth entrance animations */
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .fade-in-up:nth-child(1) { animation-delay: 0.1s; }
    .fade-in-up:nth-child(2) { animation-delay: 0.2s; }
    .fade-in-up:nth-child(3) { animation-delay: 0.3s; }
    .fade-in-up:nth-child(4) { animation-delay: 0.4s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-glass mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('hbl-konnect.index') }}" class="text-black text-decoration-none">
                        <i class="fas fa-home me-2"></i>KraveMART Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active text-black" aria-current="page">Transaction Details</li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                <h1 class="display-5 fw-bold mb-2 text-black">Transaction Details</h1>
                <p class="lead mb-0 opacity-75">Complete transaction information and processing history</p>
            </div>
            <a href="{{ route('hbl-konnect.index') }}" class="btn-glass text-decoration-none">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="container">
    <!-- Transaction Summary Card -->
    <div class="transaction-header fade-in-up">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-3">
                    <div class="transaction-icon me-4">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <div class="transaction-id">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-muted">
                            <i class="fas fa-calendar-alt me-2"></i>
                            {{ $transaction->created_at->format('F d, Y \a\t h:i A') }}
                        </div>
                    </div>
                </div>
                <div class="company-badge">
                    <i class="fas fa-store"></i>KraveMART
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="status-badge status-{{ $transaction->transaction_status }} mb-3">
                    @if($transaction->transaction_status == 'success')
                        <i class="fas fa-check-circle"></i>Transaction Successful
                    @elseif($transaction->transaction_status == 'pending')
                        <i class="fas fa-clock"></i>Processing
                    @else
                        <i class="fas fa-times-circle"></i>Transaction Failed
                    @endif
                </div>
                <div class="amount-display">
                    @php
                        $amount = $transaction->deducted_amount;
                        $isNegative = $amount < 0;
                        $displayAmount = abs($amount);
                        $amountPrefix = $isNegative ? '+' : '-';
                    @endphp
                    {{ $amountPrefix }}₨{{ number_format($displayAmount, 2) }}
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Rider Information Card -->
            <div class="card glass-card border-0 rounded-4 mb-4 fade-in-up">
                <div class="card-header bg-light border-0 rounded-top-4">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-user-circle me-2 text-primary"></i>Rider Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4 mb-md-0">
                            <div class="rider-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <h6 class="fw-bold">{{ $transaction->rider_name ?? 'Test Agent' }}</h6>
                            <small class="text-muted">Rider ID: {{ $transaction->rider_id }}</small>
                        </div>
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="info-card">
                                        <div class="info-label">
                                            <i class="fas fa-id-badge me-2"></i>Rider ID
                                        </div>
                                        <div class="info-value">{{ $transaction->rider_id }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-card">
                                        <div class="info-label">
                                            <i class="fas fa-user me-2"></i>Full Name
                                        </div>
                                        <div class="info-value">{{ $transaction->rider_name ?? 'Test Agent' }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-card">
                                        <div class="info-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>City
                                        </div>
                                        <div class="info-value">{{ $transaction->city ?? 'Rawalpindi' }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-card">
                                        <div class="info-label">
                                            <i class="fas fa-phone me-2"></i>Contact
                                        </div>
                                        <div class="info-value">{{ $transaction->rider_phone ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Information Card -->
            <div class="card glass-card border-0 rounded-4 mb-4 fade-in-up">
                <div class="card-header bg-light border-0 rounded-top-4">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Transaction Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-label">
                                    <i class="fas fa-hashtag me-2"></i>Reference ID
                                </div>
                                <div class="info-value font-monospace">
                                    {{ $transaction->reference_id ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-label">
                                    <i class="fas fa-user-tie me-2"></i>Created By
                                </div>
                                <div class="info-value">
                                    @if($transaction->user)
                                        {{ $transaction->user->name }}
                                        <br><small class="text-muted">{{ ucfirst($transaction->user->role) }}</small>
                                    @else
                                        <span class="text-muted">Super Admin</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-label">
                                    <i class="fas fa-calendar me-2"></i>Transaction Date
                                </div>
                                <div class="info-value">{{ $transaction->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-label">
                                    <i class="fas fa-clock me-2"></i>Transaction Time
                                </div>
                                <div class="info-value">{{ $transaction->created_at->format('h:i:s A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Timeline -->
            <div class="card glass-card border-0 rounded-4 mb-4 fade-in-up">
                <div class="card-header bg-light border-0 rounded-top-4">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-history me-2 text-primary"></i>Transaction Timeline
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-primary small text-uppercase mb-1">
                                        {{ $transaction->created_at->format('h:i A') }}
                                    </div>
                                    <h6 class="fw-bold mb-2">Transaction Initiated</h6>
                                    <p class="text-muted mb-0">
                                        Payment deduction request created for rider {{ $transaction->rider_id }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        @if($transaction->transaction_status == 'success')
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-success small text-uppercase mb-1">
                                        {{ $transaction->updated_at->format('h:i A') }}
                                    </div>
                                    <h6 class="fw-bold mb-2">Payment Processed Successfully</h6>
                                    <p class="text-muted mb-0">
                                        Amount of ₨{{ number_format(abs($transaction->deducted_amount), 2) }} was successfully processed
                                    </p>
                                </div>
                            </div>
                        </div>
                        @elseif($transaction->transaction_status == 'failed')
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-danger small text-uppercase mb-1">
                                        {{ $transaction->updated_at->format('h:i A') }}
                                    </div>
                                    <h6 class="fw-bold mb-2">Payment Failed</h6>
                                    <p class="text-muted mb-0">
                                        Transaction could not be completed. Please check the details and try again.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-warning small text-uppercase mb-1">
                                        {{ $transaction->updated_at->format('h:i A') }}
                                    </div>
                                    <h6 class="fw-bold mb-2">Payment Pending</h6>
                                    <p class="text-muted mb-0">
                                        Transaction is currently being processed. Please wait for completion.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Amount Breakdown -->
            <div class="card glass-card border-0 rounded-4 mb-4 fade-in-up">
                <div class="card-header bg-light border-0 rounded-top-4">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calculator me-2 text-primary"></i>Amount Breakdown
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="stat-item">
                        <div class="fw-semibold text-muted">Original Balance</div>
                        <div class="fw-bold">₨{{ number_format($transaction->current_amount ?? 177446, 2) }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="fw-semibold text-muted">
                            @if($isNegative) Amount Added @else Amount Deducted @endif
                        </div>
                        <div class="fw-bold {{ $isNegative ? 'text-success' : 'text-danger' }}">
                            {{ $amountPrefix }}₨{{ number_format($displayAmount, 2) }}
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="stat-item">
                        <div class="fw-bold text-dark">Final Balance</div>
                        <div class="fw-bold text-primary fs-5">₨{{ number_format($transaction->remaining_amount ?? 177445, 2) }}</div>
                    </div>
                </div>
            </div>
  <!-- Actions Card -->
            <!--<div class="detail-card">-->
            <!--    <div class="detail-card-header">-->
            <!--        <h5><i class="fas fa-tools me-2"></i>Actions</h5>-->
            <!--    </div>-->
            <!--    <div class="detail-card-body">-->
            <!--        <div class="d-grid gap-2">-->
            <!--            <a href="{{ route('hbl-konnect.transaction.receipt', $transaction->id) }}" -->
            <!--               class="btn btn-primary btn-action" target="_blank">-->
            <!--                <i class="fas fa-print me-2"></i>Print Receipt-->
            <!--            </a>-->
                        
            <!--            <a href="{{ route('hbl-konnect.transaction.pdf', $transaction->id) }}" -->
            <!--               class="btn btn-success btn-action" target="_blank">-->
            <!--                <i class="fas fa-download me-2"></i>Download PDF-->
            <!--            </a>-->
                        
            <!--            <a href="{{ route('hbl-konnect.index') }}" -->
            <!--               class="btn btn-outline-secondary btn-action">-->
            <!--                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard-->
            <!--            </a>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            <!-- Quick Stats -->
            <div class="card glass-card border-0 rounded-4 mb-4 fade-in-up">
                <div class="card-header bg-light border-0 rounded-top-4">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-line me-2 text-primary"></i>Quick Stats
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="stat-item">
                        <div class="fw-semibold text-muted">Transaction Size</div>
                        <div>
                            @if($displayAmount >= 10000)
                                <span class="badge bg-danger rounded-pill">Large</span>
                            @elseif($displayAmount >= 1000)
                                <span class="badge bg-warning rounded-pill">Medium</span>
                            @else
                                <span class="badge bg-success rounded-pill">Small</span>
                            @endif
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="fw-semibold text-muted">Processing Time</div>
                        <div class="fw-bold">
                            {{ $transaction->created_at->diffForHumans($transaction->updated_at) }}
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="fw-semibold text-muted">Transaction Type</div>
                        <div>
                            @if($isNegative)
                                <span class="badge bg-success rounded-pill">Credit</span>
                            @else
                                <span class="badge bg-primary rounded-pill">Debit</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Add copy functionality for reference ID
    $('.font-monospace').on('click', function() {
        const text = $(this).text().trim();
        if (text !== 'N/A') {
            navigator.clipboard.writeText(text).then(() => {
                // Show temporary success message
                const original = $(this).html();
                $(this).html('<i class="fas fa-check text-success me-1"></i>Copied!');
                setTimeout(() => {
                    $(this).html(original);
                }, 2000);
            });
        }
    });

    // Add smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
});
</script>
@endsection
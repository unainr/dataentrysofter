<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Entry System')</title>
    
    <!-- Time Restriction Meta Tags -->
    @auth
    <meta name="user-authenticated" content="true">
    <meta name="user-role" content="{{ auth()->user()->role }}">
    <meta name="time-restrictions-enabled" content="{{ auth()->user()->time_restriction_enabled ? 'true' : 'false' }}">
    <meta name="login-start-time" content="{{ auth()->user()->login_start_time }}">
    <meta name="login-end-time" content="{{ auth()->user()->login_end_time }}">
    <meta name="user-timezone" content="{{ auth()->user()->timezone ?? 'Asia/Karachi' }}">
    @endauth
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <a href="/dashboard" class="sidebar-brand">
                <i class="fas fa-database"></i>
                <span class="sidebar-brand-text">Data Entry System</span>
            </a>
        </div>

        <!-- Sidebar Navigation -->
        <div class="sidebar-nav">
            <!-- Main Navigation -->
            <div class="nav-section">
                <div class="nav-section-title">Main Navigation</div>
                <a href="/dashboard" class="nav-link tooltip-collapsed {{ request()->is('dashboard') ? 'active' : '' }}" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i>
                    <span class="nav-link-text">Dashboard</span>
                </a>
                <a href="/entries" class="nav-link tooltip-collapsed {{ request()->is('entries') ? 'active' : '' }}" data-tooltip="All Entries">
                    <i class="fas fa-list"></i>
                    <span class="nav-link-text">All Entries</span>
                    @if(isset($newEntriesCount) && $newEntriesCount > 0)
                        <span class="nav-badge">{{ $newEntriesCount }}</span>
                    @endif
                </a>
                <a href="/entries/create" class="nav-link tooltip-collapsed {{ request()->is('entries/create') ? 'active' : '' }}" data-tooltip="New Entry">
                    <i class="fas fa-plus"></i>
                    <span class="nav-link-text">New Entry</span>
                </a>
            </div>

            <!-- Wallet Section -->
            <div class="nav-section">
                <div class="nav-section-title">Wallet Management</div>
                
                @if(auth()->user()->isUser())
                <!-- My Wallet - Available only for regular users -->
                <a href="/wallet" class="nav-link tooltip-collapsed {{ request()->is('wallet') && !request()->is('wallet/*') ? 'active' : '' }}" data-tooltip="My Wallet">
                    <i class="fas fa-wallet"></i>
                    <span class="nav-link-text">My Wallet</span>
                    @php
                        // You can add a notification badge here if needed
                        // $userWallet = auth()->user()->wallet;
                        // $hasLowBalance = $userWallet && $userWallet->remaining_amount < 100;
                    @endphp
                </a>

                <!-- Request Top-up - Available only for regular users -->
                <a href="/request-topup" class="nav-link tooltip-collapsed {{ request()->is('request-topup') ? 'active' : '' }}" data-tooltip="Request Top-up">
                    <i class="fas fa-plus-circle"></i>
                    <span class="nav-link-text">Request Top-up</span>
                    @php
                        $hasPendingRequest = auth()->user()->hasPendingDepositRequest();
                    @endphp
                    @if($hasPendingRequest)
                        <span class="nav-badge bg-warning">
                            <i class="fas fa-clock" title="Pending Request"></i>
                        </span>
                    @endif
                </a>

                <!-- My Slip Submissions - Available only for regular users -->
                <!-- <a href="/my-slip-submissions" class="nav-link tooltip-collapsed {{ request()->is('my-slip-submissions') ? 'active' : '' }}" data-tooltip="My Slip Submissions">
                    <i class="fas fa-receipt"></i>
                    <span class="nav-link-text">My Slip Submissions</span>
                    @php
                        $userSubmittedSlips = \App\Models\SlipSubmission::where('user_id', auth()->id())->where('status', 'submitted')->count();
                    @endphp
                    @if($userSubmittedSlips > 0)
                        <span class="nav-badge bg-info">{{ $userSubmittedSlips }}</span>
                    @endif
                </a> -->
                @endif

                <!-- Deposit Ledger - Available only for superadmin -->
                @if(auth()->user()->isSuperAdmin())
                <a href="/ledger" class="nav-link tooltip-collapsed {{ request()->is('ledger*') ? 'active' : '' }}" data-tooltip="Deposit Ledger">
                    <i class="fas fa-book"></i>
                    <span class="nav-link-text">Ledger</span>
                </a>
                @endif

                <!-- Admin Wallet Management -->
                @can('create', App\Models\Wallet::class)
                <a href="/wallet/create" class="nav-link tooltip-collapsed {{ request()->is('wallet/create') ? 'active' : '' }}" data-tooltip="Create Wallet">
                    <i class="fas fa-credit-card"></i>
                    <span class="nav-link-text">Create Wallet</span>
                </a>
                @endcan

                @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <!-- Wallet Management for Admins -->
                <div class="nav-dropdown {{ request()->is('wallet/*') ? 'active' : '' }}">
                    <a href="#" class="nav-link tooltip-collapsed dropdown-toggle" data-tooltip="Manage Wallets" data-bs-toggle="collapse" data-bs-target="#walletSubmenu">
                        <i class="fas fa-cogs"></i>
                        <span class="nav-link-text">Manage Wallets</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="collapse {{ request()->is('wallet/*') && !request()->is('wallet/create') && !request()->is('wallet') ? 'show' : '' }}" id="walletSubmenu">
                        <div class="nav-dropdown-menu">
                            <a href="/wallet" class="nav-dropdown-link {{ request()->is('wallet') ? 'active' : '' }}">
                                <i class="fas fa-list"></i>
                                <span>All Wallets</span>
                            </a>
                            <!-- Add more admin wallet links here if needed -->
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- HBL Konnect Section - Available for all users -->
            <div class="nav-section">
                <div class="nav-section-title">KraveMART</div>
                
                <div class="nav-dropdown {{ request()->is('hbl-konnect*') ? 'active' : '' }}">
                    <a href="#" class="nav-link tooltip-collapsed dropdown-toggle" data-tooltip="HBL Konnect" data-bs-toggle="collapse" data-bs-target="#hblKonnectSubmenu">
                        <i class="fas fa-university"></i>
                        <span class="nav-link-text">KraveMART</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="collapse {{ request()->is('hbl-konnect*') ? 'show' : '' }}" id="hblKonnectSubmenu">
                        <div class="nav-dropdown-menu">
                            <a href="{{ route('hbl-konnect.index') }}" class="nav-dropdown-link {{ request()->is('hbl-konnect') ? 'active' : '' }}">
                                <i class="fas fa-home"></i>
                                <span>Dashboard</span>
                            </a>
                           
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Section -->
            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
            <div class="nav-section">
                <div class="nav-section-title">Administration</div>
                
                <!-- User Management -->
                <a href="/users" class="nav-link tooltip-collapsed {{ request()->is('users*') ? 'active' : '' }}" data-tooltip="Manage Users">
                    <i class="fas fa-users"></i>
                    <span class="nav-link-text">Manage Users</span>
                </a>

                <!-- Deposit Requests Management -->
                <a href="/admin/deposit-requests" class="nav-link tooltip-collapsed {{ request()->is('admin/deposit-requests*') ? 'active' : '' }}" data-tooltip="Deposit Requests">
                    <i class="fas fa-inbox"></i>
                    <span class="nav-link-text">Deposit Requests</span>
                    @php
                        $pendingRequestsQuery = \App\Models\DepositRequest::where('status', 'pending');
                        if (!auth()->user()->isSuperAdmin() && auth()->user()->isAdmin()) {
                            $pendingRequestsQuery->whereHas('user', function($q) {
                                $q->where('created_by', auth()->id());
                            });
                        }
                        $pendingRequestsCount = $pendingRequestsQuery->count();
                    @endphp
                    @if($pendingRequestsCount > 0)
                        <span class="nav-badge bg-danger">{{ $pendingRequestsCount }}</span>
                    @endif
                </a>

                <!-- Slip Submissions Management -->
                <!-- <a href="/admin/slip-submissions" class="nav-link tooltip-collapsed {{ request()->is('admin/slip-submissions*') ? 'active' : '' }}" data-tooltip="Slip Submissions">
                    <i class="fas fa-receipt"></i>
                    <span class="nav-link-text">Slip Submissions</span>
                    @php
                        $submittedSlipsQuery = \App\Models\SlipSubmission::where('status', 'submitted');
                        if (!auth()->user()->isSuperAdmin() && auth()->user()->isAdmin()) {
                            $submittedSlipsQuery->whereHas('user', function($q) {
                                $q->where('created_by', auth()->id());
                            });
                        }
                        $submittedSlipsCount = $submittedSlipsQuery->count();
                    @endphp
                    @if($submittedSlipsCount > 0)
                        <span class="nav-badge bg-info">{{ $submittedSlipsCount }}</span>
                    @endif
                </a> -->
                
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                <a href="{{ route('users.management') }}" class="nav-link tooltip-collapsed {{ request()->is('users/management*') || request()->is('users/sessions*') ? 'active' : '' }}" data-tooltip="User Management">
                    <i class="fas fa-users-cog"></i>
                    <span class="nav-link-text">User Management</span>
                </a>

                <!-- Session Management -->
                <a href="/test-sessions" class="nav-link tooltip-collapsed {{ request()->is('test-sessions') ? 'active' : '' }}" data-tooltip="Session Monitor">
                    <i class="fas fa-desktop"></i>
                    <span class="nav-link-text">Session Monitor</span>
                </a>

                <!-- Authentication Testing -->
                <!-- <a href="/test-restrictions" class="nav-link tooltip-collapsed {{ request()->is('test-restrictions') ? 'active' : '' }}" data-tooltip="Auth Testing">
                    <i class="fas fa-shield-alt"></i>
                    <span class="nav-link-text">Auth Testing</span>
                </a> -->
                @endif
                
                @if(auth()->user()->isSuperAdmin())
                <a href="/companies" class="nav-link tooltip-collapsed {{ request()->is('companies*') ? 'active' : '' }}" data-tooltip="Companies">
                    <i class="fas fa-building"></i>
                    <span class="nav-link-text">Companies</span>
                </a>
                @endif
            </div>
            @endif
        </div>

        <!-- User Profile Section -->
        <div class="sidebar-user">
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-details">
                        <p class="user-name">{{ auth()->user()->name }}</p>
                        <p class="user-role">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
                
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>
                        <span class="nav-link-text">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle" id="sidebarToggle" type="button">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="h4 mb-0 text-gray-800">
                    @yield('page-title', 'Dashboard')
                </h1>
            </div>
            
            <div class="d-flex align-items-center">
                @if(auth()->user()->isUser())
                <!-- Wallet Balance Quick View (if user has wallet) - Only for regular users -->
                @php
                    $currentWallet = auth()->user()->wallet ?? null;
                @endphp
                @if($currentWallet && $currentWallet->is_active)
                <div class="wallet-quick-info me-3">
                    <span class="text-muted small">Balance:</span>
                    <span class="fw-bold text-success">PKR {{ number_format($currentWallet->remaining_amount, 2) }}</span>
                </div>
                @endif

                <!-- Pending Request Alert (if user has pending request) - Only for regular users -->
                @php
                    $userPendingRequest = auth()->user()->pendingDepositRequests()->first();
                @endphp
                @if($userPendingRequest)
                <div class="pending-request-alert me-3">
                    <span class="badge bg-warning text-dark">
                        <i class="fas fa-clock me-1"></i>
                        Top-up Pending
                    </span>
                </div>
                @endif
                @endif

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/dashboard" class="text-decoration-none">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Content Body -->
        <div class="content-body page-transition">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Please fix the following errors:</strong>
                    </div>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Time Restriction Monitor -->
    @auth
    <script src="{{ asset('js/time-restriction-monitor.js') }}"></script>
    @endauth
    
    <script>
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const sidebarToggle = $('#sidebarToggle');
            const mobileOverlay = $('#mobileOverlay');
            const isMobile = window.innerWidth <= 768;
            
            // Load sidebar state from localStorage
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (sidebarCollapsed && !isMobile) {
                sidebar.addClass('collapsed');
            }

            // Sidebar toggle functionality
            sidebarToggle.on('click', function() {
                if (isMobile) {
                    sidebar.toggleClass('show');
                    mobileOverlay.toggleClass('show');
                    $('body').toggleClass('overflow-hidden');
                } else {
                    sidebar.toggleClass('collapsed');
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                }
            });

            // Mobile overlay click
            mobileOverlay.on('click', function() {
                sidebar.removeClass('show');
                mobileOverlay.removeClass('show');
                $('body').removeClass('overflow-hidden');
            });

            // Handle window resize
            $(window).on('resize', function() {
                const newIsMobile = window.innerWidth <= 768;
                if (newIsMobile !== isMobile) {
                    location.reload(); // Reload to reset mobile/desktop state
                }
            });

            // Auto-hide sidebar on mobile when clicking nav links
            $('.nav-link').on('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.removeClass('show');
                    mobileOverlay.removeClass('show');
                    $('body').removeClass('overflow-hidden');
                }
            });

            // Handle dropdown toggles
            $('.dropdown-toggle').on('click', function(e) {
                e.preventDefault();
                const target = $($(this).data('bs-target'));
                target.collapse('toggle');
                
                // Rotate arrow
                const icon = $(this).find('.dropdown-icon');
                icon.toggleClass('rotate-180');
            });

            // Add loading state to nav links
            $('.nav-link:not(.dropdown-toggle)').on('click', function(e) {
                if ($(this).attr('href') !== '#') {
                    const icon = $(this).find('i').first();
                    const originalIcon = icon.attr('class');
                    icon.attr('class', 'fas fa-spinner fa-spin');
                    
                    // Reset icon after page load (fallback)
                    setTimeout(() => {
                        icon.attr('class', originalIcon);
                    }, 3000);
                }
            });

            // Smooth scrolling for page transitions
            $('a[href^="/"]').on('click', function(e) {
                const href = $(this).attr('href');
                if (href !== '#' && !$(this).hasClass('dropdown-toggle')) {
                    $('.content-body').addClass('opacity-50');
                }
            });

            // Initialize tooltips for collapsed sidebar items
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Add ripple effect to nav links
            $('.nav-link').on('click', function(e) {
                const ripple = $('<span class="ripple"></span>');
                $(this).append(ripple);
                
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.css({
                    width: size + 'px',
                    height: size + 'px',
                    left: x + 'px',
                    top: y + 'px'
                }).addClass('ripple-animation');
                
                setTimeout(() => ripple.remove(), 600);
            });

            // Wallet balance auto-refresh (every 5 minutes)
            setInterval(function() {
                const walletQuickInfo = $('.wallet-quick-info');
                if (walletQuickInfo.length) {
                    fetch('/api/wallet/balance')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.balance.is_active) {
                                const balanceSpan = walletQuickInfo.find('.fw-bold');
                                const newBalance = 'PKR ' + parseFloat(data.balance.remaining_amount).toLocaleString('en-PK', {minimumFractionDigits: 2});
                                if (balanceSpan.text() !== newBalance) {
                                    balanceSpan.fadeOut(300, function() {
                                        $(this).text(newBalance).fadeIn(300);
                                    });
                                }
                            }
                        })
                        .catch(error => console.log('Balance refresh error:', error));
                }
            }, 300000); // 5 minutes

            // Auto-refresh pending requests count for admins (every 2 minutes)
            const depositRequestsLink = $('a[href="/admin/deposit-requests"]');
            if (depositRequestsLink.length) {
                setInterval(function() {
                    fetch('/api/admin/pending-requests-count')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const badge = depositRequestsLink.find('.nav-badge');
                                if (data.count > 0) {
                                    if (badge.length) {
                                        badge.text(data.count);
                                    } else {
                                        depositRequestsLink.append('<span class="nav-badge bg-danger">' + data.count + '</span>');
                                    }
                                } else {
                                    badge.remove();
                                }
                            }
                        })
                        .catch(error => console.log('Pending requests refresh error:', error));
                }, 120000); // 2 minutes
            }
        });

        // Add CSS for dropdown, wallet styling, new badges, and MODAL FIXES
        $('<style>').prop('type', 'text/css').html(`
            .nav-dropdown {
                position: relative;
            }
            .nav-dropdown-menu {
                padding-left: 2rem;
                background: rgba(255, 255, 255, 0.05);
                border-left: 2px solid rgba(255, 255, 255, 0.1);
                margin-left: 1rem;
            }
            .nav-dropdown-link {
                display: flex;
                align-items: center;
                padding: 0.5rem 1rem;
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
                font-size: 0.875rem;
                transition: all 0.3s ease;
            }
            .nav-dropdown-link:hover,
            .nav-dropdown-link.active {
                color: #fff;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 4px;
            }
            .nav-dropdown-link i {
                margin-right: 0.5rem;
                width: 16px;
            }
            .dropdown-icon {
                margin-left: auto;
                transition: transform 0.3s ease;
            }
            .dropdown-icon.rotate-180 {
                transform: rotate(180deg);
            }
            .wallet-quick-info {
                font-size: 0.875rem;
                padding: 0.5rem 1rem;
                background: rgba(40, 167, 69, 0.1);
                border-radius: 20px;
                border: 1px solid rgba(40, 167, 69, 0.2);
            }
            .pending-request-alert .badge {
                font-size: 0.75rem;
                padding: 0.5rem 0.75rem;
                border-radius: 15px;
            }
            .nav-badge {
                position: absolute;
                top: 8px;
                right: 8px;
                background: #dc3545;
                color: white;
                border-radius: 10px;
                padding: 2px 6px;
                font-size: 0.7rem;
                font-weight: bold;
                min-width: 18px;
                text-align: center;
            }
            .nav-badge.bg-warning {
                background: #ffc107 !important;
                color: #000 !important;
            }
            .nav-badge.bg-danger {
                background: #dc3545 !important;
                color: white !important;
            }
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                pointer-events: none;
            }
            .ripple-animation {
                animation: ripple-anim 0.6s ease-out;
            }
            @keyframes ripple-anim {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }

            /* ===== MODAL FIXES - UNIVERSAL FOR ALL MODALS ===== */
            
            /* Fix z-index issues */
            .modal {
                z-index: 999999 !important;
            }
            
            .modal-backdrop {
                z-index: 999998 !important;
            }
            
            /* Ensure modal content is clickable */
            .modal-dialog {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
            }
            
            .modal-content {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
                background: #fff !important;
                border: 1px solid rgba(0,0,0,.2) !important;
                border-radius: 0.375rem !important;
                box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15) !important;
            }
            
            /* Fix modal header */
            .modal-header {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
                background: #fff !important;
                border-bottom: 1px solid #dee2e6 !important;
                padding: 1rem !important;
            }
            
            /* Fix modal body */
            .modal-body {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
                background: #fff !important;
                padding: 1rem !important;
            }
            
            /* Fix modal footer */
            .modal-footer {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
                background: #fff !important;
                border-top: 1px solid #dee2e6 !important;
                padding: 1rem !important;
            }
            
            /* Fix all buttons inside modals */
            .modal button,
            .modal .btn,
            .modal a,
            .modal input,
            .modal select,
            .modal textarea {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
            }
            
            /* Fix close buttons */
            .modal .btn-close,
            .modal .close {
                z-index: 999999 !important;
                position: relative;
                pointer-events: auto !important;
                background: transparent !important;
                border: none !important;
                font-size: 1.5rem !important;
                cursor: pointer !important;
            }
            
            /* Fix for Bootstrap 4 close button */
            .modal .close {
                color: #000 !important;
                opacity: 0.5 !important;
            }
            
            .modal .close:hover {
                opacity: 0.75 !important;
            }
            
            /* Fix for Bootstrap 5 close button */
            .modal .btn-close {
                background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='m.235.867 8.832 8.832m-8.832 0L8.067.867'/%3e%3c/svg%3e") center/1em auto no-repeat !important;
                border: 0 !important;
                border-radius: 0.375rem !important;
                opacity: 0.5 !important;
                width: 1em !important;
                height: 1em !important;
            }
            
            .modal .btn-close:hover {
                opacity: 0.75 !important;
            }
            
            /* Fix modal backdrop clicks */
            .modal-backdrop {
                background-color: rgba(0,0,0,0.5) !important;
                pointer-events: auto !important;
            }
            
            /* Prevent body scroll when modal is open */
            body.modal-open {
                overflow: hidden !important;
                padding-right: 0 !important;
            }
            
            /* Fix for custom modals */
            .custom-modal {
                z-index: 999999 !important;
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                height: 100% !important;
                pointer-events: auto !important;
            }
            
            .custom-modal-backdrop {
                z-index: 999998 !important;
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                height: 100% !important;
                background: rgba(0,0,0,0.5) !important;
                pointer-events: auto !important;
            }
            
            .custom-modal-dialog {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
                margin: 1.75rem auto !important;
                max-width: 500px !important;
            }
            
            .custom-modal-content {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
                background: #fff !important;
                border-radius: 0.375rem !important;
                box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15) !important;
            }
            
            /* Fix for loading modals */
            .loading-spinner {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: none !important;
            }
            
            /* Fix for any overlapping elements */
            .sidebar {
                z-index: 1000 !important;
            }
            
            .main-content {
                z-index: 1 !important;
            }
            
            .content-header {
                z-index: 10 !important;
            }
            
            /* Fix for alerts that might overlap modals */
            .alert {
                z-index: 999997 !important;
            }
            
            /* Fix for dropdowns inside modals */
            .modal .dropdown-menu {
                z-index: 999999 !important;
                position: absolute !important;
                pointer-events: auto !important;
            }
            
            /* Fix for tooltips inside modals */
            .modal .tooltip {
                z-index: 999999 !important;
                pointer-events: none !important;
            }
            
            /* Fix for any form elements inside modals */
            .modal form {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
            }
            
            .modal .form-control,
            .modal .form-select,
            .modal .form-check-input {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
            }
            
            /* Fix for images inside modals */
            .modal img {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
                max-width: 100% !important;
                height: auto !important;
            }
            
            /* Fix for tables inside modals */
            .modal table {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
            }
            
            /* Ensure modal shows properly */
            .modal.show {
                display: block !important;
            }
            
            .modal.fade.show {
                opacity: 1 !important;
            }
            
            /* Fix for any custom styled buttons */
            .modal .btn-primary,
            .modal .btn-secondary,
            .modal .btn-success,
            .modal .btn-danger,
            .modal .btn-warning,
            .modal .btn-info,
            .modal .btn-light,
            .modal .btn-dark {
                z-index: 999999 !important;
                position: relative !important;
                pointer-events: auto !important;
            }
        `).appendTo('head');

        // ===== MODAL FIXES - DISABLE BACKDROP COMPLETELY =====
        
        // Completely disable Bootstrap backdrop and force modal to work with scrolling
        $(document).on('show.bs.modal', '.modal', function(e) {
            const modal = $(this);
            
            // Remove any existing backdrop
            $('.modal-backdrop').remove();
            
            // Set modal properties to work without backdrop
            modal.css({
                'z-index': '1050',
                'background-color': 'rgba(0,0,0,0.5)', // Add dark background to modal itself
                'pointer-events': 'auto'
            });
            
            // Ensure modal dialog and content are clickable
            modal.find('.modal-dialog').css({
                'z-index': '1060',
                'pointer-events': 'auto',
                'position': 'relative'
            });
            
            modal.find('.modal-content').css({
                'z-index': '1070',
                'pointer-events': 'auto',
                'position': 'relative',
                'background-color': '#fff'
            });
            
            // Force all elements inside modal to be clickable
            modal.find('*').css({
                'pointer-events': 'auto',
                'position': 'relative',
                'z-index': 'auto'
            });
            
            console.log('Modal fixed without backdrop:', modal.attr('id'));
        });
        
        // Handle tall modals and enable scrolling
        $(document).on('shown.bs.modal', '.modal', function() {
            const modal = $(this);
            const modalContent = modal.find('.modal-content');
            const modalBody = modal.find('.modal-body');
            
            // Remove backdrop
            $('.modal-backdrop').remove();
            
            // Check if modal is taller than viewport
            const viewportHeight = $(window).height();
            const modalHeight = modalContent.outerHeight();
            
            if (modalHeight > (viewportHeight - 40)) {
                // Modal is too tall, enable scrolling
                modalContent.addClass('tall-modal');
                modalBody.addClass('scrollable');
                
                console.log('Tall modal detected - scrolling enabled');
            }
            
            // Ensure modal body can scroll if content is long
            setTimeout(() => {
                const bodyHeight = modalBody[0].scrollHeight;
                const bodyVisibleHeight = modalBody.outerHeight();
                
                if (bodyHeight > bodyVisibleHeight) {
                    modalBody.css({
                        'overflow-y': 'auto',
                        'max-height': 'calc(100vh - 200px)'
                    });
                    console.log('Modal body scrolling enabled');
                }
            }, 100);
            
            console.log('Modal height check completed');
        });
        
        // Remove backdrop after modal is shown
        $(document).on('shown.bs.modal', '.modal', function() {
            $('.modal-backdrop').remove();
            console.log('Backdrop removed for modal:', $(this).attr('id'));
        });
        
        // Force click events to work on modal buttons
        $(document).on('click', '.modal button, .modal .btn', function(e) {
            console.log('Modal button clicked:', this);
            // Don't stop propagation, let it work normally
        });
        
        // Handle modal background clicks (since we removed backdrop)
        $(document).on('click', '.modal', function(e) {
            // Only close if clicking the modal background, not its content
            if (e.target === this) {
                $(this).modal('hide');
            }
        });
        
        // Prevent modal content clicks from closing modal
        $(document).on('click', '.modal-dialog', function(e) {
            e.stopPropagation();
        });
        
        // Global modal helper functions with backdrop disabled
        window.showModal = function(modalId) {
            const modal = $('#' + modalId);
            if (modal.length) {
                // Show modal without backdrop
                modal.modal({
                    backdrop: false,
                    keyboard: true
                });
            }
        };
        
        window.hideModal = function(modalId) {
            const modal = $('#' + modalId);
            if (modal.length) {
                modal.modal('hide');
            }
        };
        
        // Debug function to test modal buttons
        window.testModalButtons = function() {
            $('.modal button').each(function(index) {
                const btn = $(this);
                console.log('Button ' + index + ':', this);
                console.log('  - Z-index:', btn.css('z-index'));
                console.log('  - Pointer events:', btn.css('pointer-events'));
                console.log('  - Position:', btn.css('position'));
                console.log('  - Visible:', btn.is(':visible'));
                console.log('  - Clickable:', !btn.is(':disabled'));
            });
        };
        
        // Force fix all existing modals on page load
        setTimeout(function() {
            $('.modal').each(function() {
                const modal = $(this);
                
                // Remove any existing backdrops
                $('.modal-backdrop').remove();
                
                // Set up modal without backdrop
                modal.css({
                    'z-index': '1050',
                    'pointer-events': 'auto'
                });
                
                modal.find('.modal-dialog').css({
                    'z-index': '1060',
                    'pointer-events': 'auto'
                });
                
                modal.find('.modal-content').css({
                    'z-index': '1070',
                    'pointer-events': 'auto'
                });
                
                modal.find('*').css({
                    'pointer-events': 'auto',
                    'position': 'relative'
                });
            });
            console.log('All modals fixed on page load - backdrop disabled');
        }, 100);
        
        // Continuously remove any backdrops that might appear
        setInterval(function() {
            if ($('.modal-backdrop').length > 0) {
                $('.modal-backdrop').remove();
                console.log('Removed unwanted backdrop');
            }
        }, 500);
    </script>
 
    @stack('scripts')
    @yield('scripts')
</body>
</html>
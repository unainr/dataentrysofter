@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Enhanced Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Users</p>
                                    <h5 class="font-weight-bolder mb-0">{{ $stats['total_users'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="fas fa-users text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Active Users</p>
                                    <h5 class="font-weight-bolder mb-0 text-success">{{ $stats['online_users'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                    <i class="fas fa-circle text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Inactive Users</p>
                                    <h5 class="font-weight-bolder mb-0 text-secondary">{{ $stats['offline_users'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                    <i class="fas fa-circle text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if(auth()->user()->isSuperAdmin())
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Admins</p>
                                    <h5 class="font-weight-bolder mb-0 text-info">{{ $stats['admins'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                    <i class="fas fa-user-shield text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Regular Users</p>
                                    <h5 class="font-weight-bolder mb-0 text-warning">{{ $stats['regular_users'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                    <i class="fas fa-user text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Logins</p>
                                    <h5 class="font-weight-bolder mb-0 text-primary">{{ $stats['logged_in_today'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="fas fa-calendar-day text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">My Users</p>
                                    <h5 class="font-weight-bolder mb-0 text-warning">{{ $stats['my_users'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                    <i class="fas fa-users-cog text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Logins</p>
                                    <h5 class="font-weight-bolder mb-0 text-primary">{{ $stats['logged_in_today'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="fas fa-calendar-day text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Main User Management Table -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-users-cog me-2"></i>
                            User Management & Activity Monitor
                        </h6>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <a href="{{ route('users.password.form', auth()->id()) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-key"></i> Change My Password
                                </a>
                            </div>
                            <div class="me-3">
                                <button class="btn btn-sm btn-info" onclick="refreshUserData()">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                            <div>
                                <span class="badge bg-success me-1">
                                    <i class="fas fa-circle me-1"></i>Active
                                </span>
                                <span class="badge bg-secondary">
                                    <i class="fas fa-circle me-1"></i>Inactive
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body px-0 pt-0 pb-2">
                        @if($users && $users->count() > 0)
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0" id="usersTable">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Role</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Created By</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Activity Status</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Last Login</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr id="user-row-{{ $user->id }}">
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="avatar bg-{{ $user->role === 'superadmin' ? 'danger' : ($user->role === 'admin' ? 'primary' : 'success') }} text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <span>{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{ $user->name }}</h6>
                                                    <p class="text-xs text-secondary mb-0">
                                                        ID: {{ $user->id }}
                                                        @if($user->createdUsers->count() > 0)
                                                        | {{ $user->createdUsers->count() }} users
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $user->email }}</p>
                                        </td>
                                        <td>
                                            <span class="badge 
                                                @if($user->role === 'superadmin') bg-gradient-danger
                                                @elseif($user->role === 'admin') bg-gradient-primary
                                                @else bg-gradient-success @endif">
                                                <i class="fas fa-{{ $user->role === 'superadmin' ? 'crown' : ($user->role === 'admin' ? 'user-shield' : 'user') }} me-1"></i>
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                {{ $user->creator ? $user->creator->name : 'System' }}
                                            </p>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($user->is_logged_in)
                                                    <div class="activity-indicator active me-2"></div>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-circle me-1"></i>
                                                        Active
                                                    </span>
                                                @else
                                                    <div class="activity-indicator inactive me-2"></div>
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-circle me-1"></i>
                                                        Inactive
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <p class="text-xs font-weight-bold mb-0">
                                                    {{ $user->last_login_at ? $user->last_login_at->format('M d, Y') : 'Never' }}
                                                </p>
                                                @if($user->last_login_at)
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ $user->last_login_at->format('H:i') }}
                                                    ({{ $user->last_login_at->diffForHumans() }})
                                                </p>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap">
                                                @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $user->created_by == auth()->id()) || auth()->id() == $user->id)
                                                    
                                                    <!-- Change Password Button -->
                                                    <a href="{{ route('users.password.form', $user->id) }}" class="btn btn-sm btn-info me-1 mb-1">
                                                        <i class="fas fa-key"></i> Password
                                                    </a>
                                                    
                                                    <!-- Logout Button (only if user is logged in) -->
                                                    @if($user->is_logged_in)
                                                    <form action="{{ route('users.logout', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to log out {{ $user->name }}?')">
                                                            <i class="fas fa-sign-out-alt"></i> Logout
                                                        </button>
                                                    </form>
                                                    @endif
                                                    
                                                    @if(auth()->user()->isSuperAdmin())
                                                        @if($user->role === 'admin')
                                                        <!-- Reassign Users Button -->
                                                        <a href="{{ route('users.reassign.form', $user->id) }}" class="btn btn-sm btn-warning me-1 mb-1">
                                                            <i class="fas fa-exchange-alt"></i> Reassign
                                                        </a>
                                                        
                                                        <!-- Demote Admin Button -->
                                                        <form action="{{ route('users.demote', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Are you sure you want to demote {{ $user->name }} to regular user? All their users will be reassigned to you.')">
                                                                <i class="fas fa-arrow-down"></i> Demote
                                                            </button>
                                                        </form>
                                                        
                                                        <!-- Delete Admin Button -->
                                                        <form action="{{ route('users.delete.admin', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete {{ $user->name }}? All their users will be reassigned to you. This action cannot be undone.')">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                        
                                                        @elseif($user->role === 'user')
                                                        <!-- Promote User Button -->
                                                        <form action="{{ route('users.promote', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to promote {{ $user->name }} to admin?')">
                                                                <i class="fas fa-arrow-up"></i> Promote
                                                            </button>
                                                        </form>
                                                        @endif
                                                    @endif
                                                @else
                                                    <span class="text-muted small">No actions available</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-4">
                            <div class="alert alert-info mb-0">
                                <h5><i class="fas fa-info-circle me-2"></i>No Users Found</h5>
                                <p>No users are available for your role ({{ auth()->user()->role }}) or there might be a permission issue.</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    @push('styles')
    <style>
        .activity-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .activity-indicator.active {
            background-color: #28a745;
            box-shadow: 0 0 6px rgba(40, 167, 69, 0.6);
            animation: pulse 2s infinite;
        }
        
        .activity-indicator.inactive {
            background-color: #6c757d;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 6px rgba(40, 167, 69, 0.6);
            }
            50% {
                box-shadow: 0 0 12px rgba(40, 167, 69, 0.8);
            }
            100% {
                box-shadow: 0 0 6px rgba(40, 167, 69, 0.6);
            }
        }
        
        .card {
            transition: transform 0.2s ease-in-out;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        
        .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        .avatar {
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .modal-content {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .modal-header {
            border-bottom: 1px solid #e9ecef;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .modal-header .btn-close {
            filter: invert(1);
        }
        
        .input-group .btn {
            border-left: none;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#usersTable').DataTable({
                responsive: true,
                pageLength: 25,
                order: [[4, 'desc'], [0, 'asc']], // Order by activity status, then name
                columnDefs: [
                    { orderable: false, targets: [6] } // Disable sorting on Actions column
                ],
                language: {
                    search: "Search users:",
                    lengthMenu: "Show _MENU_ users per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ users",
                    infoEmpty: "No users found",
                    infoFiltered: "(filtered from _MAX_ total users)"
                }
            });
            
            // Auto-refresh user data every 30 seconds
            setInterval(refreshUserData, 30000);
        });
        
                
        function refreshUserData() {
            const refreshBtn = document.querySelector('[onclick="refreshUserData()"]');
            const originalContent = refreshBtn.innerHTML;
            
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
            refreshBtn.disabled = true;
            
            // Reload the page to get fresh data
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        }
        
                
        // Show success message with auto-hide
        @if(session('success'))
        setTimeout(() => {
            const alert = document.querySelector('.alert-success');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
        @endif
    </script>
    @endpush
@endsection
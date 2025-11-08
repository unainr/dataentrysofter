@extends('layouts.app')

@section('content')
<!-- Main content wrapper for better layout control -->
<div class="main-content-wrapper">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Users Management</h1>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New User
            </a>
        </div>

        <!-- Enhanced table card with proper structure -->
        <div class="card table-card shadow-sm">
            <div class="card-body p-0 d-flex flex-column">
                <div class="table-wrapper">
                    <div class="table-container">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="col-name">
                                        <i class="fas fa-user me-2"></i>Name
                                    </th>
                                    <th class="col-email">
                                        <i class="fas fa-envelope me-2"></i>Email
                                    </th>
                                    <th class="col-role">
                                        <i class="fas fa-shield-alt me-2"></i>Role
                                    </th>
                                    <th class="col-status">
                                        <i class="fas fa-circle me-2"></i>Login Status
                                    </th>
                                    <th class="col-restrictions">
                                        <i class="fas fa-clock me-2"></i>Time Restrictions
                                    </th>
                                    <th class="col-creator">
                                        <i class="fas fa-user-plus me-2"></i>Created By
                                    </th>
                                    <th class="col-date">
                                        <i class="fas fa-calendar me-2"></i>Created At
                                    </th>
                                    <th class="col-actions">
                                        <i class="fas fa-cogs me-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr class="user-row" data-user-id="{{ $user->id }}">
                                        <td class="col-name">
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                                </div>
                                                <div class="user-info">
                                                    <span class="text-truncate fw-medium" title="{{ $user->name }}">{{ $user->name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-email">
                                            <span class="text-truncate" title="{{ $user->email }}">{{ $user->email }}</span>
                                        </td>
                                        <td class="col-role">
                                            <span class="badge 
                                                @if($user->role === 'superadmin') bg-danger
                                                @elseif($user->role === 'admin') bg-primary
                                                @elseif($user->role === 'viewer') bg-info
                                                @else bg-success @endif">
                                                @if($user->role === 'viewer')
                                                    <i class="fas fa-eye me-1"></i>Viewer Admin
                                                @elseif($user->role === 'admin')
                                                    <i class="fas fa-user-cog me-1"></i>{{ ucfirst($user->role) }}
                                                @elseif($user->role === 'superadmin')
                                                    <i class="fas fa-crown me-1"></i>Super Admin
                                                @else
                                                    <i class="fas fa-user me-1"></i>{{ ucfirst($user->role) }}
                                                @endif
                                            </span>
                                            @if($user->isViewer())
                                                <small class="text-muted d-block mt-1">
                                                    <i class="fas fa-key me-1"></i>Permissions: {{ $user->getViewerPermissionsCount() }}/{{ count(\App\Models\User::getAvailableViewerPermissions()) }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="col-status">
                                            @if($user->is_logged_in)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-circle me-1"></i>Online
                                                </span>
                                                @if($user->last_login_at)
                                                    <small class="text-muted d-block mt-1">
                                                        <i class="fas fa-clock me-1"></i>{{ $user->last_login_at->diffForHumans() }}
                                                    </small>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-circle me-1"></i>Offline
                                                </span>
                                            @endif
                                        </td>
                                        <td class="col-restrictions">
                                            @if($user->isAdmin() || $user->isSuperAdmin())
                                                <span class="text-muted">
                                                    <i class="fas fa-infinity me-1"></i>No restrictions
                                                </span>
                                            @elseif($user->time_restriction_enabled)
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i>Restricted
                                                </span>
                                                <small class="text-muted d-block mt-1">{{ $user->login_time_range }}</small>
                                                @if(!$user->canLoginAtCurrentTime())
                                                    <small class="text-danger d-block">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>Currently outside allowed hours
                                                    </small>
                                                @endif
                                            @else
                                                <span class="text-muted">
                                                    <i class="fas fa-check me-1"></i>No restrictions
                                                </span>
                                            @endif
                                        </td>
                                        <td class="col-creator">
                                            <span class="text-truncate" title="{{ $user->creator ? $user->creator->name : 'System' }}">
                                                <i class="fas fa-{{ $user->creator ? 'user' : 'cog' }} me-1"></i>
                                                {{ $user->creator ? $user->creator->name : 'System' }}
                                            </span>
                                        </td>
                                        <td class="col-date">
                                            <span title="{{ $user->created_at->format('F d, Y \a\t g:i A') }}">
                                                {{ $user->created_at->format('M d, Y') }}
                                            </span>
                                        </td>
                                        <td class="col-actions">
                                            <div class="btn-group-vertical btn-group-sm action-buttons" role="group">
                                                @if($user->isViewer() && (auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $user->created_by == auth()->id())))
                                                    <button type="button" class="btn btn-sm btn-outline-primary mb-1 permission-btn" 
                                                            data-bs-toggle="offcanvas" 
                                                            data-bs-target="#permissionsOffcanvas"
                                                            data-user-id="{{ $user->id }}"
                                                            data-user-name="{{ $user->name }}"
                                                            data-permissions="{{ json_encode($user->getViewerPermissionsArray()) }}"
                                                            title="Manage Permissions">
                                                        <i class="fas fa-key"></i> Permissions
                                                    </button>
                                                @endif
                                                
                                                @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $user->created_by == auth()->id()))
                                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-success mb-1" title="Edit User">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline delete-form" 
                                                          data-user-name="{{ $user->name }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger delete-btn" title="Delete User">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data-row">
                                        <td colspan="8" class="text-center py-5">
                                            <div class="no-data-content">
                                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No users found</h5>
                                                <p class="text-muted mb-0">There are no users to display at the moment.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Bootstrap Offcanvas for Viewer Permissions -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="permissionsOffcanvas" aria-labelledby="permissionsOffcanvasLabel">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title" id="permissionsOffcanvasLabel">
            <i class="fas fa-key me-2"></i>Viewer Permissions
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="permissionsForm" method="POST">
            @csrf
            <div class="mb-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">User: <span id="offcanvasUserName" class="text-primary"></span></h6>
                        <small class="text-muted">Configure viewer permissions for this user</small>
                    </div>
                </div>
                <div class="alert alert-info border-0 mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>Select which sections this viewer admin can access. All permissions are read-only.</small>
                </div>
            </div>
            
            <div class="permissions-list">
                @foreach(\App\Models\User::getAvailableViewerPermissions() as $key => $label)
                <div class="permission-item mb-3 p-3 border rounded-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="viewer_permissions[]" 
                               value="{{ $key }}" id="offcanvas_permission_{{ $key }}">
                        <label class="form-check-label w-100 cursor-pointer" for="offcanvas_permission_{{ $key }}">
                            <div class="d-flex align-items-start">
                                <div class="me-3 flex-shrink-0 permission-icon">
                                    @switch($key)
                                        @case('manual_entries')
                                            <i class="fas fa-edit text-success fa-lg"></i>
                                            @break
                                        @case('hbl_entries')
                                            <i class="fas fa-shipping-fast text-info fa-lg"></i>
                                            @break
                                        @case('user_management')
                                            <i class="fas fa-users text-primary fa-lg"></i>
                                            @break
                                        @case('wallet_management')
                                            <i class="fas fa-wallet text-warning fa-lg"></i>
                                            @break
                                        @case('reports')
                                            <i class="fas fa-chart-bar text-danger fa-lg"></i>
                                            @break
                                    @endswitch
                                </div>
                                <div class="flex-grow-1">
                                    <strong class="d-block permission-title">{{ $label }}</strong>
                                    <small class="text-muted permission-description">
                                        @switch($key)
                                            @case('manual_entries')
                                                Can view and filter manual data entries
                                                @break
                                            @case('hbl_entries')
                                                Can view and filter HBL transaction entries
                                                @break
                                            @case('user_management')
                                                Can view user management pages (read-only)
                                                @break
                                            @case('wallet_management')
                                                Can view wallet and credit information (read-only)
                                                @break
                                            @case('reports')
                                                Can access reports and analytics sections
                                                @break
                                        @endswitch
                                    </small>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="alert alert-warning border-0 mb-4">
                <div class="d-flex">
                    <i class="fas fa-shield-alt me-3 mt-1 flex-shrink-0"></i>
                    <div>
                        <strong>Security Note:</strong><br>
                        <small>Viewer admins have read-only access and cannot create, edit, or delete any records. Changes take effect immediately.</small>
                    </div>
                </div>
            </div>
            
            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-lg" id="savePermissionsBtn">
                    <i class="fas fa-save me-2"></i>Update Permissions
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Enhanced styles for sidebar layout compatibility and better UX */

/* Prevent horizontal overflow globally */
html, body {
    overflow-x: hidden;
    max-width: 100vw;
}

/* Main wrapper with proper flex layout */
.main-content-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Container adjustments for proper sidebar layout */
.container-fluid {
    flex: 1;
    display: flex;
    flex-direction: column;
    max-width: 100%;
    padding-left: 15px;
    padding-right: 15px;
    overflow-x: hidden;
}

/* Enhanced table card */
.table-card {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 0;
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(108, 117, 125, 0.075) !important; /* Removed black */
}

.table-card .card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 0;
}

/* Table wrapper for better control */
.table-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 0;
}

/* Enhanced table container with proper height management */
.table-container {
    flex: 1;
    overflow-x: auto;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    max-width: 100%;
    border-radius: 0.375rem;
    /* Dynamic height calculation - adjust based on your layout */
    max-height: calc(100vh - 200px);
    min-height: 400px;
    position: relative;
}

/* Enhanced table styling */
.table {
    min-width: 1200px;
    margin-bottom: 0;
    white-space: nowrap;
    table-layout: fixed;
    background-color: #fff;
}

.table th,
.table td {
    vertical-align: middle;
    padding: 14px 10px;
    overflow: hidden;
    text-overflow: ellipsis;
    border-color: #e9ecef;
    font-size: 0.875rem;
}

/* Enhanced sticky header */
.table thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #f8f9fa !important;
    border-bottom: 2px solid #dee2e6;
    box-shadow: 0 2px 4px rgba(108, 117, 125, 0.1); /* Removed black */
    font-weight: 600;
    color: #495057;
    white-space: nowrap;
}

/* Optimized column widths */
.col-name { width: 200px; }
.col-email { width: 220px; }
.col-role { width: 160px; }
.col-status { width: 140px; }
.col-restrictions { width: 200px; }
.col-creator { width: 140px; }
.col-date { width: 120px; }
.col-actions { width: 160px; }

/* Enhanced user avatar */
.user-avatar {
    width: 36px;
    height: 36px;
    font-size: 0.875rem;
    font-weight: 600;
    flex-shrink: 0;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(108, 117, 125, 0.1); /* Removed black */
}

/* User info styling */
.user-info {
    min-width: 0;
    flex: 1;
}

.user-info .fw-medium {
    font-weight: 500 !important;
    color: #495057; /* Changed from #212529 to avoid black */
}

/* Enhanced text truncation */
.text-truncate {
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Enhanced badges */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.35em 0.65em;
    border-radius: 0.375rem;
}

/* Action buttons improvements */
.action-buttons {
    min-width: 140px;
}

.action-buttons .btn {
    margin-bottom: 4px;
    border-radius: 0.375rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.action-buttons .btn:last-child {
    margin-bottom: 0;
}

.action-buttons .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(108, 117, 125, 0.1); /* Removed black */
}

/* Enhanced table row hover effects */
.user-row {
    transition: all 0.2s ease;
    cursor: pointer;
}

.user-row:hover {
    background-color: #f8f9fa !important;
    transform: translateX(2px);
}

/* No data state styling */
.no-data-row td {
    padding: 3rem 1rem;
}

.no-data-content {
    opacity: 0.7;
}

/* Enhanced offcanvas */
.offcanvas-end {
    width: 500px !important;
    max-width: 100vw;
}

.offcanvas-body {
    padding: 1.5rem;
    overflow-x: hidden;
    overflow-y: auto;
}

/* Enhanced permission items */
.permission-item {
    transition: all 0.25s ease;
    cursor: pointer;
    border: 1px solid #e9ecef !important;
    background-color: #fff;
    position: relative;
    overflow: hidden;
}

.permission-item:hover {
    background-color: #f8f9fa;
    border-color: #0d6efd !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(108, 117, 125, 0.1); /* Removed black */
}

.permission-item .form-check-input:checked + .form-check-label {
    color: #0d6efd;
}

.permission-item .form-check-input:checked + .form-check-label .permission-icon i {
    transform: scale(1.1);
}

.permission-item .form-check-input:checked ~ * {
    background-color: rgba(13, 110, 253, 0.05);
}

/* Permission item icons */
.permission-icon {
    transition: all 0.2s ease;
}

.permission-icon i {
    transition: all 0.2s ease;
}

/* Permission labels */
.permission-title {
    font-weight: 600 !important;
    color: #495057; /* Changed from #212529 to avoid black */
    margin-bottom: 0.25rem;
}

.permission-description {
    line-height: 1.4;
    color: #6c757d !important;
}

/* Cursor pointer for clickable elements */
.cursor-pointer {
    cursor: pointer;
}

/* Scrollable permissions list */
.permissions-list {
    max-height: calc(100vh - 400px);
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 8px;
}

/* Enhanced scrollbar for permissions list */
.permissions-list::-webkit-scrollbar {
    width: 6px;
}

.permissions-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.permissions-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
    transition: background 0.2s ease;
}

.permissions-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Enhanced scrollbar for table container */
.table-container::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
    transition: background 0.2s ease;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Loading state */
.btn-loading {
    position: relative;
    pointer-events: none;
    opacity: 0.7;
}

.btn-loading .spinner-border {
    width: 1rem;
    height: 1rem;
}

/* Sidebar layout adjustments */
.sidebar-layout .main-content-wrapper {
    margin-left: 250px;
    transition: margin-left 0.3s ease;
}

.sidebar-layout.sidebar-collapsed .main-content-wrapper {
    margin-left: 60px;
}

.sidebar-layout.sidebar-hidden .main-content-wrapper {
    margin-left: 0;
}

/* Enhanced responsive design */
@media (max-width: 1400px) {
    .col-name { width: 180px; }
    .col-email { width: 200px; }
    .col-restrictions { width: 180px; }
    
    .table-container {
        max-height: calc(100vh - 220px);
    }
}

@media (max-width: 1200px) {
    .sidebar-layout .main-content-wrapper {
        margin-left: 0;
    }
    
    .table {
        min-width: 1000px;
    }
    
    .col-name { width: 160px; }
    .col-email { width: 180px; }
    .col-restrictions { width: 160px; }
    
    .table-container {
        max-height: calc(100vh - 180px);
        min-height: 350px;
    }
}

@media (max-width: 992px) {
    .table th,
    .table td {
        padding: 10px 8px;
        font-size: 0.8rem;
    }
    
    .user-avatar {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
    }
    
    .btn-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .table-container {
        max-height: calc(100vh - 160px);
        min-height: 300px;
    }
}

@media (max-width: 768px) {
    .offcanvas-end {
        width: 100% !important;
    }
    
    .table {
        min-width: 900px;
    }
    
    .table th,
    .table td {
        padding: 8px 6px;
        font-size: 0.75rem;
    }
    
    .col-name { width: 140px; }
    .col-email { width: 160px; }
    .col-role { width: 130px; }
    .col-status { width: 110px; }
    .col-restrictions { width: 150px; }
    .col-creator { width: 110px; }
    .col-date { width: 100px; }
    .col-actions { width: 130px; }
    
    .table-container {
        max-height: calc(100vh - 140px);
        min-height: 250px;
    }
    
    .permissions-list {
        max-height: calc(100vh - 350px);
    }
}

@media (max-width: 576px) {
    .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .table-container {
        max-height: calc(100vh - 120px);
        min-height: 200px;
    }
    
    .permissions-list {
        max-height: calc(100vh - 320px);
    }
    
    .user-avatar {
        width: 28px;
        height: 28px;
        font-size: 0.7rem;
    }
}

/* Print styles */
@media print {
    .action-buttons,
    .offcanvas,
    .btn {
        display: none !important;
    }
    
    .table-container {
        overflow: visible !important;
        max-height: none !important;
    }
    
    .table {
        font-size: 0.7rem;
    }
}

/* Light mode theme - ensuring white backgrounds */
.table {
    background-color: #ffffff !important;
    color: #495057;
}

.table thead th {
    background-color: #f8f9fa !important;
    color: #495057;
}

.user-row:hover {
    background-color: #f8f9fa !important;
}

.permission-item {
    background-color: #ffffff !important;
    border-color: #e9ecef !important;
    color: #495057;
}

.permission-item:hover {
    background-color: #f8f9fa !important;
}

.permission-title {
    color: #495057 !important;
}

/* Offcanvas white theme */
.offcanvas {
    background-color: #ffffff !important;
}

.offcanvas-body {
    background-color: #ffffff !important;
}

/* Dark mode support (if you use it) - updated to use white theme */
@media (prefers-color-scheme: dark) {
    .table {
        background-color: #ffffff !important;
        color: #495057;
    }
    
    .table thead th {
        background-color: #f8f9fa !important;
        color: #495057;
    }
    
    .user-row:hover {
        background-color: #f8f9fa !important;
    }
    
    .permission-item {
        background-color: #ffffff !important;
        border-color: #e9ecef !important;
        color: #495057;
    }
    
    .permission-item:hover {
        background-color: #f8f9fa !important;
    }
    
    .permission-title {
        color: #495057 !important;
    }
    
    .offcanvas {
        background-color: #ffffff !important;
    }
    
    .offcanvas-body {
        background-color: #ffffff !important;
    }
}

/* Accessibility improvements */
.btn:focus,
.form-check-input:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

/* Smooth transitions for better UX */
* {
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
}

/* Ensure proper z-index layering */
.table-container {
    z-index: 1;
}

.offcanvas {
    z-index: 1055;
}

.offcanvas-backdrop {
    z-index: 1050;
}

/* Fix for potential Bootstrap conflicts */
.card {
    overflow: visible;
}
</style>
@endsection

@section('scripts')
<script>
// Enhanced JavaScript with better functionality and error handling
document.addEventListener('DOMContentLoaded', function() {
    
    // Enhanced permission loading function
    function loadPermissionsData(userId, userName, currentPermissions) {
        try {
            // Set user name in offcanvas
            const userNameElement = document.getElementById('offcanvasUserName');
            if (userNameElement) {
                userNameElement.textContent = userName;
            }
            
            // Set form action
            const form = document.getElementById('permissionsForm');
            if (form) {
                form.action = `/users/${userId}/viewer-permissions`;
            }
            
            // Clear all checkboxes first
            document.querySelectorAll('input[name="viewer_permissions[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check current permissions
            if (currentPermissions && Array.isArray(currentPermissions)) {
                currentPermissions.forEach(permission => {
                    const checkbox = document.getElementById(`offcanvas_permission_${permission}`);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });
            }
        } catch (error) {
            console.error('Error loading permissions data:', error);
            showAlert('Error loading permissions data', 'error');
        }
    }
    
    // Enhanced permission button click handlers
    document.querySelectorAll('.permission-btn').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.dataset.userId;
            const userName = this.dataset.userName;
            const permissions = JSON.parse(this.dataset.permissions || '[]');
            
            loadPermissionsData(userId, userName, permissions);
        });
    });
    
    // Enhanced form submission
    const permissionsForm = document.getElementById('permissionsForm');
    if (permissionsForm) {
        permissionsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitButton = this.querySelector('#savePermissionsBtn');
            const originalText = submitButton.innerHTML;
            
            // Show loading state
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Updating...';
            submitButton.disabled = true;
            submitButton.classList.add('btn-loading');
            
            // Clear any existing alerts in offcanvas
            const existingAlerts = document.querySelectorAll('.offcanvas-body .alert:not(.alert-info):not(.alert-warning)');
            existingAlerts.forEach(alert => alert.remove());
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success || data.message) {
                    // Show success message in main container
                    showAlert(data.message || 'Permissions updated successfully!', 'success');
                    
                    // Close offcanvas
                    const offcanvasElement = document.getElementById('permissionsOffcanvas');
                    const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
                    if (offcanvas) {
                        offcanvas.hide();
                    }
                    
                    // Reload page after a short delay
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.error || 'Failed to update permissions');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert(`Error updating permissions: ${error.message}`, 'error');
            })
            .finally(() => {
                // Reset button
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
                submitButton.classList.remove('btn-loading');
            });
        });
    }
    
    // Enhanced delete form handling
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userName = this.dataset.userName;
            const deleteButton = this.querySelector('.delete-btn');
            
            // Custom confirmation dialog
            if (confirm(`Are you sure you want to delete user "${userName}"?\n\nThis action cannot be undone.`)) {
                // Show loading state
                const originalText = deleteButton.innerHTML;
                deleteButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Deleting...';
                deleteButton.disabled = true;
                
                // Submit form
                this.submit();
            }
        });
    });
    
    // Enhanced permission item click handlers
    document.querySelectorAll('.permission-item').forEach(item => {
        item.addEventListener('click', function(e) {
            // Don't trigger if clicking directly on checkbox or label
            if (e.target.type === 'checkbox' || e.target.tagName === 'LABEL' || e.target.closest('label')) {
                return;
            }
            
            const checkbox = this.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                
                // Add visual feedback
                this.classList.toggle('selected', checkbox.checked);
                
                // Trigger change event for any additional handlers
                checkbox.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
        
        // Add selected class if checkbox is already checked
        const checkbox = item.querySelector('input[type="checkbox"]');
        if (checkbox && checkbox.checked) {
            item.classList.add('selected');
        }
    });
    
    // Enhanced table row interactions
    document.querySelectorAll('.user-row').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 2px 8px rgba(108, 117, 125, 0.1)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.boxShadow = '';
        });
    });
    
    // Handle offcanvas events
    const permissionsOffcanvas = document.getElementById('permissionsOffcanvas');
    if (permissionsOffcanvas) {
        permissionsOffcanvas.addEventListener('shown.bs.offcanvas', function () {
            // Prevent body scroll and adjust for scrollbar
            document.body.style.paddingRight = '0px';
            document.body.style.overflow = 'hidden';
            
            // Focus first checkbox for accessibility
            const firstCheckbox = this.querySelector('input[type="checkbox"]');
            if (firstCheckbox) {
                setTimeout(() => firstCheckbox.focus(), 300);
            }
        });

        permissionsOffcanvas.addEventListener('hidden.bs.offcanvas', function () {
            // Restore body scroll
            document.body.style.paddingRight = '';
            document.body.style.overflow = '';
            
            // Clear any temporary alerts
            const tempAlerts = this.querySelectorAll('.temp-alert');
            tempAlerts.forEach(alert => alert.remove());
        });
    }
    
    // Enhanced table responsiveness
    function adjustTableLayout() {
        const tableContainer = document.querySelector('.table-container');
        const sidebar = document.querySelector('.sidebar');
        
        if (tableContainer) {
            const windowHeight = window.innerHeight;
            const headerHeight = document.querySelector('header')?.offsetHeight || 0;
            const footerHeight = document.querySelector('footer')?.offsetHeight || 0;
            const containerPadding = 200; // Base padding
            
            // Adjust for sidebar
            let sidebarOffset = 0;
            if (sidebar && window.innerWidth > 992) {
                sidebarOffset = sidebar.offsetWidth;
            }
            
            const availableHeight = windowHeight - headerHeight - footerHeight - containerPadding;
            tableContainer.style.maxHeight = `${Math.max(availableHeight, 300)}px`;
            
            // Reset horizontal scroll position
            tableContainer.scrollLeft = 0;
        }
    }
    
    // Call on page load
    adjustTableLayout();
    
    // Enhanced window resize handler
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(adjustTableLayout, 250);
    });
    
    // Keyboard navigation for table
    document.addEventListener('keydown', function(e) {
        if (e.target.closest('.table-container')) {
            const tableContainer = document.querySelector('.table-container');
            
            switch(e.key) {
                case 'ArrowLeft':
                    if (e.ctrlKey) {
                        e.preventDefault();
                        tableContainer.scrollLeft -= 100;
                    }
                    break;
                case 'ArrowRight':
                    if (e.ctrlKey) {
                        e.preventDefault();
                        tableContainer.scrollLeft += 100;
                    }
                    break;
                case 'Home':
                    if (e.ctrlKey) {
                        e.preventDefault();
                        tableContainer.scrollLeft = 0;
                    }
                    break;
                case 'End':
                    if (e.ctrlKey) {
                        e.preventDefault();
                        tableContainer.scrollLeft = tableContainer.scrollWidth;
                    }
                    break;
            }
        }
    });
    
    // Enhanced alert system
    function showAlert(message, type = 'info', duration = 5000) {
        const alertTypes = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        };
        
        const alertIcons = {
            'success': 'fas fa-check-circle',
            'error': 'fas fa-exclamation-triangle',
            'warning': 'fas fa-exclamation-circle',
            'info': 'fas fa-info-circle'
        };
        
        const alertClass = alertTypes[type] || 'alert-info';
        const alertIcon = alertIcons[type] || 'fas fa-info-circle';
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show shadow-sm`;
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="${alertIcon} me-3"></i>
                <div class="flex-grow-1">${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        // Insert alert at the top of the container
        const container = document.querySelector('.container-fluid');
        const firstChild = container.firstElementChild;
        container.insertBefore(alertDiv, firstChild);
        
        // Auto-dismiss after specified duration
        if (duration > 0) {
            setTimeout(() => {
                if (alertDiv && alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, duration);
        }
        
        return alertDiv;
    }
    
    // Enhanced search functionality (if you want to add it)
    function initializeSearch() {
        const searchInput = document.getElementById('userSearch');
        if (searchInput) {
            let searchTimer;
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    const searchTerm = this.value.toLowerCase().trim();
                    const tableRows = document.querySelectorAll('.user-row');
                    
                    tableRows.forEach(row => {
                        const userName = row.querySelector('.col-name .text-truncate').textContent.toLowerCase();
                        const userEmail = row.querySelector('.col-email .text-truncate').textContent.toLowerCase();
                        const userRole = row.querySelector('.col-role .badge').textContent.toLowerCase();
                        
                        const isVisible = userName.includes(searchTerm) || 
                                        userEmail.includes(searchTerm) || 
                                        userRole.includes(searchTerm);
                        
                        row.style.display = isVisible ? '' : 'none';
                    });
                    
                    // Update no results message
                    updateNoResultsMessage(searchTerm);
                }, 300);
            });
        }
    }
    
    function updateNoResultsMessage(searchTerm) {
        const visibleRows = document.querySelectorAll('.user-row[style=""]').length;
        const noDataRow = document.querySelector('.no-data-row');
        
        if (visibleRows === 0 && searchTerm) {
            if (!noDataRow) {
                const tbody = document.querySelector('.table tbody');
                const noResultsRow = document.createElement('tr');
                noResultsRow.className = 'no-results-row';
                noResultsRow.innerHTML = `
                    <td colspan="8" class="text-center py-5">
                        <div class="no-data-content">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No users found</h5>
                            <p class="text-muted mb-0">No users match your search criteria for "${searchTerm}".</p>
                        </div>
                    </td>
                `;
                tbody.appendChild(noResultsRow);
            }
        } else {
            const noResultsRow = document.querySelector('.no-results-row');
            if (noResultsRow) {
                noResultsRow.remove();
            }
        }
    }
    
    // Initialize search if search input exists
    initializeSearch();
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Performance optimization: Throttle scroll events
    let scrollTimer;
    const tableContainer = document.querySelector('.table-container');
    if (tableContainer) {
        tableContainer.addEventListener('scroll', function() {
            if (!scrollTimer) {
                scrollTimer = setTimeout(() => {
                    // Add any scroll-based functionality here
                    scrollTimer = null;
                }, 100);
            }
        });
    }
    
    // Initialize tooltips if Bootstrap tooltips are available
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Add global error handler for better debugging
    window.addEventListener('error', function(e) {
        console.error('Global error:', e.error);
        // You can add error reporting here if needed
    });
    
    // Console log for debugging (remove in production)
    console.log('Users Management page initialized successfully');
});

// Global function to be called from Blade template
window.loadPermissionsData = function(userId, userName, currentPermissions) {
    const event = new CustomEvent('loadPermissions', {
        detail: { userId, userName, currentPermissions }
    });
    document.dispatchEvent(event);
};

// Listen for the custom event
document.addEventListener('loadPermissions', function(e) {
    const { userId, userName, currentPermissions } = e.detail;
    
    try {
        // Set user name in offcanvas
        const userNameElement = document.getElementById('offcanvasUserName');
        if (userNameElement) {
            userNameElement.textContent = userName;
        }
        
        // Set form action
        const form = document.getElementById('permissionsForm');
        if (form) {
            form.action = `/users/${userId}/viewer-permissions`;
        }
        
        // Clear all checkboxes first
        document.querySelectorAll('input[name="viewer_permissions[]"]').forEach(checkbox => {
            checkbox.checked = false;
            checkbox.closest('.permission-item')?.classList.remove('selected');
        });
        
        // Check current permissions
        if (currentPermissions && Array.isArray(currentPermissions)) {
            currentPermissions.forEach(permission => {
                const checkbox = document.getElementById(`offcanvas_permission_${permission}`);
                if (checkbox) {
                    checkbox.checked = true;
                    checkbox.closest('.permission-item')?.classList.add('selected');
                }
            });
        }
    } catch (error) {
        console.error('Error loading permissions data:', error);
        if (typeof showAlert === 'function') {
            showAlert('Error loading permissions data', 'error');
        }
    }
});
</script>
@endsection
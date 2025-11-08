@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Debug Info (Remove this in production) -->
        <div class="alert alert-info mb-3">
            <strong>Debug:</strong> Users Count: {{ $users->count() }} | Your Role: {{ auth()->user()->role }}
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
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
                                    <i class="ni ni-single-02 text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Online Users</p>
                                    <h5 class="font-weight-bolder mb-0 text-success">{{ $stats['online_users'] ?? 0 }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                    <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if(auth()->user()->isSuperAdmin())
            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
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
                                    <i class="ni ni-badge text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card">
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
                                    <i class="ni ni-circle-08 text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="col-xl-3 col-sm-6">
                <div class="card">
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
                                    <i class="ni ni-circle-08 text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">User Sessions Management</h6>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <a href="{{ route('users.password.form', auth()->id()) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-key"></i> Change My Password
                                </a>
                            </div>
                            <div>
                                <span class="badge bg-success">Online</span> - Currently logged in (Active)
                                <span class="badge bg-secondary ms-2">Offline</span> - Currently logged out (Inactive)
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body px-0 pt-0 pb-2">
                        @if($users && $users->count() > 0)
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Role</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Created By</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Last Login</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <span>{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <span>{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($user->role === 'superadmin') bg-danger
                                                @elseif($user->role === 'admin') bg-primary
                                                @else bg-success @endif">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>{{ $user->creator ? $user->creator->name : 'System' }}</td>
                                        <td>
                                            @if($user->is_logged_in)
                                                <span class="badge bg-success"><i class="fas fa-circle me-1"></i> Online (Active)</span>
                                            @else
                                                <span class="badge bg-secondary"><i class="fas fa-circle me-1"></i> Offline (Inactive)</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</td>
                                        <td>
                                            <div class="d-flex flex-wrap">
                                                @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $user->created_by == auth()->id()) || auth()->id() == $user->id)
                                                    @if($user->is_logged_in)
                                                    <form action="{{ route('users.logout', $user->id) }}" method="POST" class="me-1 mb-1">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to log out this user?')">
                                                            <i class="fas fa-sign-out-alt"></i> Logout
                                                        </button>
                                                    </form>
                                                    @endif
                                                    
                                                    <a href="{{ route('users.password.form', $user->id) }}" class="btn btn-sm btn-info me-1 mb-1">
                                                        <i class="fas fa-key"></i> Password
                                                    </a>
                                                    
                                                    @if(auth()->user()->isSuperAdmin())
                                                        @if($user->role === 'admin')
                                                        <a href="{{ route('users.reassign.form', $user->id) }}" class="btn btn-sm btn-warning me-1 mb-1">
                                                            <i class="fas fa-exchange-alt"></i> Reassign
                                                        </a>
                                                        <form action="{{ route('users.demote', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Are you sure you want to demote this admin to regular user? All their users will be reassigned to you.')">
                                                                <i class="fas fa-arrow-down"></i> Demote
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('users.delete.admin', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this admin? All their users will be reassigned to you. This action cannot be undone.')">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                        @elseif($user->role === 'user')
                                                        <form action="{{ route('users.promote', $user->id) }}" method="POST" class="d-inline me-1 mb-1">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to promote this user to admin?')">
                                                                <i class="fas fa-arrow-up"></i> Promote
                                                            </button>
                                                        </form>
                                                        @endif
                                                    @endif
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
                                <h5>No Users Found</h5>
                                <p>No users are available for your role ({{ auth()->user()->role }}) or there might be a permission issue.</p>
                                <p><strong>Debug Info:</strong></p>
                                <ul class="list-unstyled">
                                    <li>Your ID: {{ auth()->user()->id }}</li>
                                    <li>Your Role: {{ auth()->user()->role }}</li>
                                    <li>Total Users in DB: {{ \App\Models\User::count() }}</li>
                                    <li>Users Collection: {{ $users ? $users->count() : 'NULL' }}</li>
                                </ul>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<!DOCTYPE html>
<html>
<head>
    <title>User Sessions - Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>User Sessions Management</h1>
        
        <!-- Debug Info -->
        <div class="alert alert-info">
            <h5>Debug Information:</h5>
            <p><strong>Current User:</strong> {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
            <p><strong>Total Users in Database:</strong> {{ \App\Models\User::count() }}</p>
            <p><strong>Users Collection Count:</strong> {{ $users->count() }}</p>
        </div>
        
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Users</h5>
                        <h2>{{ $stats['total_users'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Online Users</h5>
                        <h2>{{ $stats['online_users'] }}</h2>
                    </div>
                </div>
            </div>
            @if(auth()->user()->isSuperAdmin())
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5>Admins</h5>
                        <h2>{{ $stats['admins'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>Regular Users</h5>
                        <h2>{{ $stats['regular_users'] }}</h2>
                    </div>
                </div>
            </div>
            @else
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>My Users</h5>
                        <h2>{{ $stats['my_users'] }}</h2>
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Users Table -->
        <div class="card">
            <div class="card-header">
                <h5>User List</h5>
            </div>
            <div class="card-body">
                @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created By</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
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
                                        <span class="badge bg-success">
                                            <i class="fas fa-circle"></i> Online
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-circle"></i> Offline
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</td>
                                <td>
                                    @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $user->created_by == auth()->id()) || auth()->id() == $user->id)
                                        
                                        @if($user->is_logged_in)
                                        <form method="POST" action="{{ route('users.logout', $user->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Logout this user?')">
                                                <i class="fas fa-sign-out-alt"></i> Logout
                                            </button>
                                        </form>
                                        @endif
                                        
                                        <a href="{{ route('users.password.form', $user->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-key"></i> Password
                                        </a>
                                        
                                        @if(auth()->user()->isSuperAdmin())
                                            @if($user->role === 'admin')
                                            <a href="{{ route('users.reassign.form', $user->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-exchange-alt"></i> Reassign
                                            </a>
                                            
                                            <form method="POST" action="{{ route('users.demote', $user->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Demote to user?')">
                                                    <i class="fas fa-arrow-down"></i> Demote
                                                </button>
                                            </form>
                                            
                                            <form method="POST" action="{{ route('users.delete.admin', $user->id) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete admin? Users will be reassigned.')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                            
                                            @elseif($user->role === 'user')
                                            <form method="POST" action="{{ route('users.promote', $user->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Promote to admin?')">
                                                    <i class="fas fa-arrow-up"></i> Promote
                                                </button>
                                            </form>
                                            @endif
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-warning">
                    <h5>No Users Found</h5>
                    <p>No users are available for your role or there might be a permission issue.</p>
                    <p><strong>Your Role:</strong> {{ auth()->user()->role }}</p>
                    <p><strong>Your ID:</strong> {{ auth()->user()->id }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Raw Data Debug -->
        <div class="mt-4">
            <div class="card">
                <div class="card-header">
                    <h5>Raw Data (Debug)</h5>
                </div>
                <div class="card-body">
                    <pre>{{ print_r($users->toArray(), true) }}</pre>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
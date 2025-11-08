@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0">
                        <h6 class="mb-0">Reassign Users from {{ $sourceAdmin->name }}</h6>
                    </div>
                    
                    <div class="card-body">
                        @if($targetAdmins->isEmpty())
                            <div class="alert alert-warning">
                                No other admin users available for reassignment.
                            </div>
                            <a href="{{ route('users.sessions') }}" class="btn btn-secondary">Back to User Sessions</a>
                        @else
                            <form action="{{ route('users.reassign', $sourceAdmin->id) }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="target_admin_id" class="form-label">Select Target Admin</label>
                                    <select class="form-select @error('target_admin_id') is-invalid @enderror" id="target_admin_id" name="target_admin_id" required>
                                        <option value="">-- Select Admin --</option>
                                        @foreach($targetAdmins as $admin)
                                            <option value="{{ $admin->id }}">{{ $admin->name }} ({{ $admin->email }})</option>
                                        @endforeach
                                    </select>
                                    @error('target_admin_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                @if(isset($usersToReassign) && $usersToReassign->count() > 0)
                                <div class="mb-3">
                                    <h6>Users to be reassigned ({{ $usersToReassign->count() }}):</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($usersToReassign as $user)
                                                <tr>
                                                    <td>{{ $user->name }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                        @if($user->is_logged_in)
                                                            <span class="badge bg-success">Online</span>
                                                        @else
                                                            <span class="badge bg-secondary">Offline</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif
                                
                                <div class="alert alert-warning">
                                    <strong>Warning:</strong> This action will reassign {{ isset($usersToReassign) ? $usersToReassign->count() : 0 }} user(s) currently assigned to {{ $sourceAdmin->name }} to the selected admin.
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('users.sessions') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to reassign all users from {{ $sourceAdmin->name }} to the selected admin?')">
                                        Reassign Users
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
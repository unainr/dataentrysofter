@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3">Edit User: {{ $user->name }}</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Leave blank to keep current password</small>
                </div>
                
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control">
                    <small class="text-muted">Only required if changing password</small>
                </div>
                
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" required
                            class="form-select @error('role') is-invalid @enderror">
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        @if(auth()->user()->isSuperAdmin())
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="viewer" {{ old('role', $user->role) == 'viewer' ? 'selected' : '' }}>Viewer Admin</option>
                        @endif
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <strong>User:</strong> Can create entries and use HBL features<br>
                        @if(auth()->user()->isSuperAdmin())
                        <strong>Admin:</strong> Can manage users and all system features<br>
                        <strong>Viewer Admin:</strong> Can view all data but cannot create, edit, or delete anything
                        @endif
                    </small>
                </div>

                <!-- Time Restrictions Section -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Login Time Restrictions</h5>
                        <small class="text-muted">Configure when this user can login (Pakistan Time)</small>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="time_restriction_enabled" id="time_restriction_enabled" 
                                       value="1" {{ old('time_restriction_enabled', $user->time_restriction_enabled) ? 'checked' : '' }}
                                       class="form-check-input @error('time_restriction_enabled') is-invalid @enderror">
                                <label for="time_restriction_enabled" class="form-check-label">
                                    Enable time-based login restrictions
                                </label>
                                @error('time_restriction_enabled')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">When enabled, user can only login during specified hours</small>
                        </div>

                        <div id="time-restriction-fields" style="display: {{ old('time_restriction_enabled', $user->time_restriction_enabled) ? 'block' : 'none' }};">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="login_start_time" class="form-label">Start Time</label>
                                        <input type="time" name="login_start_time" id="login_start_time" 
                                               value="{{ old('login_start_time', $user->login_start_time ?: '09:00') }}"
                                               class="form-control @error('login_start_time') is-invalid @enderror">
                                        @error('login_start_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">User can login from this time</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="login_end_time" class="form-label">End Time</label>
                                        <input type="time" name="login_end_time" id="login_end_time" 
                                               value="{{ old('login_end_time', $user->login_end_time ?: '17:00') }}"
                                               class="form-control @error('login_end_time') is-invalid @enderror">
                                        @error('login_end_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">User cannot login after this time</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="timezone" class="form-label">Timezone</label>
                                <select name="timezone" id="timezone" 
                                        class="form-select @error('timezone') is-invalid @enderror">
                                    <option value="Asia/Karachi" {{ old('timezone', $user->timezone ?: 'Asia/Karachi') == 'Asia/Karachi' ? 'selected' : '' }}>
                                        Pakistan Time (Asia/Karachi)
                                    </option>
                                    <option value="UTC" {{ old('timezone', $user->timezone) == 'UTC' ? 'selected' : '' }}>
                                        UTC
                                    </option>
                                </select>
                                @error('timezone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <strong>Note:</strong> 
                                <ul class="mb-0">
                                    <li>Time restrictions apply to login attempts only</li>
                                    <li>Users already logged in will be automatically logged out when their time expires</li>
                                    <li>Cross-midnight ranges are supported (e.g., 22:00 to 06:00)</li>
                                    <li>Admins and Super Admins are not affected by time restrictions</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary me-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const timeRestrictionCheckbox = document.getElementById('time_restriction_enabled');
    const timeRestrictionFields = document.getElementById('time-restriction-fields');
    
    function toggleTimeRestrictionFields() {
        if (timeRestrictionCheckbox.checked) {
            timeRestrictionFields.style.display = 'block';
        } else {
            timeRestrictionFields.style.display = 'none';
        }
    }
    
    // Initial state
    toggleTimeRestrictionFields();
    
    // Listen for changes
    timeRestrictionCheckbox.addEventListener('change', toggleTimeRestrictionFields);
});
</script>
@endsection
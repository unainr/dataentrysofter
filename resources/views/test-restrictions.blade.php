@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3">Authentication & Time Restrictions Test</h1>
        <p class="text-muted">This page demonstrates the enhanced authentication system with time-based restrictions.</p>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Current User Status</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Name:</strong></td>
                            <td>{{ auth()->user()->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ auth()->user()->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Role:</strong></td>
                            <td>
                                <span class="badge 
                                    @if(auth()->user()->role === 'superadmin') bg-danger
                                    @elseif(auth()->user()->role === 'admin') bg-primary
                                    @else bg-success @endif">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Login Status:</strong></td>
                            <td>
                                @if(auth()->user()->is_logged_in)
                                    <span class="badge bg-success">Online</span>
                                @else
                                    <span class="badge bg-secondary">Offline</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Session ID:</strong></td>
                            <td><code>{{ session()->getId() }}</code></td>
                        </tr>
                        <tr>
                            <td><strong>Stored Session:</strong></td>
                            <td><code>{{ auth()->user()->session_id ?? 'None' }}</code></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Time Restrictions</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Restrictions Enabled:</strong></td>
                            <td>
                                @if(auth()->user()->time_restriction_enabled)
                                    <span class="badge bg-warning text-dark">Yes</span>
                                @else
                                    <span class="badge bg-success">No</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Allowed Hours:</strong></td>
                            <td>{{ auth()->user()->login_time_range }}</td>
                        </tr>
                        <tr>
                            <td><strong>Timezone:</strong></td>
                            <td>{{ auth()->user()->timezone ?? 'Asia/Karachi' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Current Time:</strong></td>
                            <td>{{ now()->setTimezone(auth()->user()->timezone ?? 'Asia/Karachi')->format('g:i A') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Can Login Now:</strong></td>
                            <td>
                                @if(auth()->user()->canLoginAtCurrentTime())
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-danger">No</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Test Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="/test-single-session" class="btn btn-primary" target="_blank">
                            Test Single Session (JSON)
                        </a>
                        <a href="/test-time-restrictions" class="btn btn-info" target="_blank">
                            Test Time Restrictions (JSON)
                        </a>
                        <a href="/test-multiple-browsers" class="btn btn-warning" target="_blank">
                            Test Multiple Browsers (JSON)
                        </a>
                        <a href="/dashboard" class="btn btn-success">
                            Go to Dashboard
                        </a>
                        <a href="/users" class="btn btn-secondary">
                            Manage Users
                        </a>
                        <form action="/logout" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info">
                <h6><strong>How to Test:</strong></h6>
                <ol class="mb-0">
                    <li><strong>Single Session:</strong> Try logging in from another browser/incognito window with the same account</li>
                    <li><strong>Time Restrictions:</strong> Create a user with time restrictions and try logging in outside allowed hours</li>
                    <li><strong>Navigation Fix:</strong> Navigate between different pages to ensure no unexpected logouts</li>
                    <li><strong>Admin Bypass:</strong> Admins and Super Admins are not affected by time restrictions</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
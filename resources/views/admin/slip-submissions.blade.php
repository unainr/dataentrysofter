@extends('layouts.app')

@section('title', 'Slip Submissions')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-receipt"></i> Slip Submissions</h1>
                <p class="text-muted">Review and manage user slip submissions</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-paper-plane fa-2x mb-2"></i>
                    <h3>{{ $stats['submitted'] }}</h3>
                    <p class="mb-0">Submitted</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3>{{ $stats['reviewed'] }}</h3>
                    <p class="mb-0">Reviewed</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-list fa-2x mb-2"></i>
                    <h3>{{ $stats['total'] }}</h3>
                    <p class="mb-0">Total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-filter"></i> Filter Submissions</h6>
                </div>
                <div class="card-body">
                    <form method="GET" class="row">
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="user" class="form-label">User</label>
                            <input type="text" name="user" id="user" class="form-control" placeholder="Search by user name..." value="{{ request('user') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="account" class="form-label">Account</label>
                            <select name="account" id="account" class="form-control">
                                <option value="">All Accounts</option>
                                @php
                                    $accounts = \App\Models\SlipSubmission::distinct('account_name')->pluck('account_name')->sort();
                                @endphp
                                @foreach($accounts as $account)
                                    <option value="{{ $account }}" {{ request('account') === $account ? 'selected' : '' }}>{{ $account }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Submissions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-table"></i> Slip Submissions
                        <span class="badge badge-secondary ml-2">{{ $submissions->total() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Account</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Slip Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                <tr class="{{ $submission->status === 'submitted' ? 'table-info' : '' }}">
                                    <td><strong>#{{ $submission->id }}</strong></td>
                                    <td>
                                        <div>
                                            <strong>{{ $submission->user->name }}</strong><br>
                                            <small class="text-muted">{{ $submission->user->email }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $submission->account_name }}</td>
                                    <td>
                                        <span class="badge {{ $submission->getStatusBadgeClass() }}">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $submission->created_at->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $submission->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($submission->slip_image)
                                        <a href="/admin/slip-submissions/{{ $submission->id }}/image" target="_blank" class="btn btn-sm btn-outline-primary" title="View Slip">
                                            <i class="fas fa-image"></i> View
                                        </a>
                                        @else
                                        <span class="text-muted">No image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="/admin/slip-submissions/{{ $submission->id }}" class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i> Details
                                        </a>
                                        
                                        @if($submission->status === 'submitted')
                                        <a href="/admin/slip-submissions/{{ $submission->id }}/review" class="btn btn-sm btn-success" title="Review Submission">
                                            <i class="fas fa-gavel"></i> Review
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $submissions->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No slip submissions found</h4>
                        <p class="text-muted">Slip submissions will appear here when users submit them.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals removed - now using separate pages -->

@endsection

@push('styles')
<style>
    .table-info {
        background-color: rgba(23, 162, 184, 0.1) !important;
    }
    
    .card {
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    .modal-lg {
        max-width: 900px;
    }
    
    #slipImageDisplay {
        max-height: 70vh;
        object-fit: contain;
    }
</style>
@endpush

@push('scripts')
<script>
// All modal-related JavaScript removed - now using separate pages
console.log('Admin slip submissions page loaded - using separate pages for all actions');
</script>
@endpush
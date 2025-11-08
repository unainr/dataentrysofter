<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Request Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>Request ID:</strong></td>
                                <td>#{{ str_pad($depositRequest->id, 4, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <td><strong>User:</strong></td>
                                <td>{{ $depositRequest->user->name ?? 'Unknown User' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $depositRequest->user->email ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Account:</strong></td>
                                <td>{{ $depositRequest->account_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Amount:</strong></td>
                                <td class="fw-bold text-success">₨{{ number_format($depositRequest->requested_amount, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $depositRequest->status === 'approved' ? 'success' : ($depositRequest->status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($depositRequest->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $depositRequest->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Reviewed:</strong></td>
                                <td>
                                    @if($depositRequest->reviewed_at)
                                        {{ $depositRequest->reviewed_at->format('M d, Y h:i A') }}
                                    @else
                                        <span class="text-muted">Not reviewed</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Reviewed By:</strong></td>
                                <td>
                                    @if($depositRequest->reviewer)
                                        {{ $depositRequest->reviewer->name }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($depositRequest->description)
                <div class="mt-3">
                    <strong>Description:</strong>
                    <p class="mt-2 p-3 bg-light rounded">{{ $depositRequest->description }}</p>
                </div>
                @endif
                
                @if($depositRequest->admin_notes)
                <div class="mt-3">
                    <strong>Admin Notes:</strong>
                    <p class="mt-2 p-3 bg-warning bg-opacity-10 rounded border border-warning border-opacity-25">
                        {{ $depositRequest->admin_notes }}
                    </p>
                </div>
                @endif
            </div>
        </div>
        
        @if($depositRequest->deposit_slip)
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-image me-2 text-success"></i>Deposit Slip
                </h6>
            </div>
            <div class="card-body text-center">
                <img src="{{ route('ledger.deposit-slip', $depositRequest->id) }}" 
                     class="img-fluid rounded shadow" 
                     alt="Deposit Slip"
                     style="max-height: 400px;">
                <div class="mt-3">
                    <a href="{{ route('ledger.deposit-slip', $depositRequest->id) }}" 
                       target="_blank" 
                       class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-external-link-alt me-1"></i>View Full Size
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-user me-2 text-info"></i>User Information
                </h6>
            </div>
            <div class="card-body text-center">
                <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                    {{ strtoupper(substr($depositRequest->user->name ?? 'U', 0, 1)) }}
                </div>
                
                <h5 class="mb-1">{{ $depositRequest->user->name ?? 'Unknown User' }}</h5>
                <p class="text-muted mb-3">{{ $depositRequest->user->email ?? 'N/A' }}</p>
                
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <div class="border rounded p-3">
                            <div class="h4 text-primary mb-1">
                                ₨{{ number_format($depositRequest->requested_amount, 2) }}
                            </div>
                            <small class="text-muted">Requested Amount</small>
                        </div>
                    </div>
                </div>
                
                @if($depositRequest->user->wallet)
                <div class="mt-3 p-3 bg-light rounded">
                    <h6 class="mb-2">Current Wallet Status</h6>
                    <div class="d-flex justify-content-between">
                        <span>Balance:</span>
                        <strong class="text-success">₨{{ number_format($depositRequest->user->wallet->remaining_amount, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Status:</span>
                        <span class="badge bg-{{ $depositRequest->user->wallet->is_active ? 'success' : 'danger' }}">
                            {{ $depositRequest->user->wallet->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
                @else
                <div class="mt-3 p-3 bg-warning bg-opacity-10 rounded border border-warning border-opacity-25">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <small>User has no wallet assigned</small>
                </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-clock me-2 text-warning"></i>Timeline
                </h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Request Created</h6>
                            <small class="text-muted">{{ $depositRequest->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                    </div>
                    
                    @if($depositRequest->reviewed_at)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-{{ $depositRequest->status === 'approved' ? 'success' : 'danger' }}"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Request {{ ucfirst($depositRequest->status) }}</h6>
                            <small class="text-muted">
                                {{ $depositRequest->reviewed_at->format('M d, Y h:i A') }}
                                @if($depositRequest->reviewer)
                                    <br>by {{ $depositRequest->reviewer->name }}
                                @endif
                            </small>
                        </div>
                    </div>
                    @else
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Pending Review</h6>
                            <small class="text-muted">Waiting for admin action</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -25px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-size: 0.9rem;
}

.timeline-content small {
    font-size: 0.8rem;
}
</style>
@extends('layouts.app')

@section('title', 'Deposit Request Processed')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle"></i> 
                        Deposit Request {{ ucfirst($status) }} Successfully!
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle fa-2x float-left mr-3"></i>
                        <h5>Request Processed Successfully</h5>
                        <p class="mb-0">
                            The deposit request #{{ $depositRequest->id }} has been <strong>{{ $status }}</strong> successfully.
                        </p>
                    </div>

                    <!-- Request Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user"></i> User Information</h6>
                            <div class="bg-light p-3 rounded">
                                <strong>Name:</strong> {{ $depositRequest->user->name }}<br>
                                <strong>Email:</strong> {{ $depositRequest->user->email }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-money-bill-wave"></i> Request Details</h6>
                            <div class="bg-light p-3 rounded">
                                <strong>Amount:</strong> PKR {{ number_format($depositRequest->requested_amount, 2) }}<br>
                                <strong>Account:</strong> {{ $depositRequest->account_name }}<br>
                                <strong>Status:</strong> 
                                <span class="badge {{ $depositRequest->getStatusBadgeClass() }}">
                                    {{ ucfirst($depositRequest->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($status === 'approved' && isset($walletAmount))
                    <div class="alert alert-info">
                        <i class="fas fa-wallet"></i>
                        <strong>Wallet Updated:</strong> PKR {{ number_format($walletAmount, 2) }} has been added to {{ $depositRequest->user->name }}'s wallet.
                    </div>
                    @endif

                    @if($depositRequest->admin_notes)
                    <div class="mb-4">
                        <h6><i class="fas fa-sticky-note"></i> Admin Notes</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $depositRequest->admin_notes }}
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="text-center">
                        <a href="/admin/deposit-requests" class="btn btn-primary">
                            <i class="fas fa-list"></i> Back to Deposit Requests
                        </a>
                        <a href="/admin/deposit-requests/{{ $depositRequest->id }}" class="btn btn-outline-info ml-2">
                            <i class="fas fa-eye"></i> View Request Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .alert {
        border: none;
        border-radius: 8px;
    }
    
    .badge {
        font-size: 0.8em;
    }
</style>
@endpush
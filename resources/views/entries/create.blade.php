@extends('layouts.app')

@section('content')
<h2>New Entry</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="/entries">
            @csrf
            <div class="mb-3">
                <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>
                <select class="form-select" id="company_id" name="company_id" required>
                    <option value="">Select Company</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }} ({{ $company->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ old('name') }}" placeholder="Enter customer name" required>
            </div>

            <div class="mb-3">
                <label for="account_number" class="form-label">Account Number <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="account_number" name="account_number" 
                       value="{{ old('account_number') }}" placeholder="Enter account number" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control" id="amount" name="amount" 
                       value="{{ old('amount') }}" placeholder="Enter amount" required>
                <small class="text-warning">
                    <i class="fas fa-info-circle me-1"></i>
                    Credits will be deducted equal to the amount you enter
                </small>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="phone" name="phone" 
                       value="{{ old('phone') }}" placeholder="Enter phone number" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Submit Entry
                </button>
                <a href="/dashboard" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
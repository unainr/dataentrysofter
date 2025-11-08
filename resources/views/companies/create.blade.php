@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3">Add New Company</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('companies.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Company Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="code" class="form-label">Company Code</label>
                    <input type="text" name="code" id="code" value="{{ old('code') }}" required
                           class="form-control @error('code') is-invalid @enderror">
                    <small class="form-text text-muted">Maximum 10 characters, must be unique</small>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-end">
                    <a href="{{ route('companies.index') }}" class="btn btn-secondary me-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Create Company
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

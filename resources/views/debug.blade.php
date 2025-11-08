<!DOCTYPE html>
<html>
<head>
    <title>Debug Info</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .debug-section { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        .debug-title { font-weight: bold; color: #333; margin-bottom: 10px; }
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Debug Information</h1>
    
    <div class="debug-section">
        <div class="debug-title">Current User:</div>
        <pre>{{ print_r(auth()->user()->toArray(), true) }}</pre>
    </div>
    
    <div class="debug-section">
        <div class="debug-title">All Users:</div>
        <pre>{{ print_r(\App\Models\User::all()->toArray(), true) }}</pre>
    </div>
    
    <div class="debug-section">
        <div class="debug-title">User Roles:</div>
        @foreach(\App\Models\User::all() as $user)
            <p>{{ $user->name }} ({{ $user->email }}) - Role: {{ $user->role }} - Created by: {{ $user->created_by }}</p>
        @endforeach
    </div>
    
    <div class="debug-section">
        <div class="debug-title">Database Columns:</div>
        <pre>{{ print_r(\Schema::getColumnListing('users'), true) }}</pre>
    </div>
</body>
</html>
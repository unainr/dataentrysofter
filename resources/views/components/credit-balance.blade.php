@props(['user' => null])

@php
    $user = $user ?? auth()->user();
    $wallet = $user ? $user->wallet : null;
    $isAdmin = $user && ($user->isAdmin() || $user->isSuperAdmin());
@endphp

@if(!$isAdmin && $user)
<div class="credit-balance-widget bg-white rounded-lg shadow-sm border p-4 mb-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900">Credit Balance</p>
                @if($wallet && $wallet->is_active)
                    <p class="text-2xl font-bold text-gray-900">
                        PKR {{ number_format($wallet->remaining_amount, 2) }}
                    </p>
                    <div class="mt-1">
                        <div class="flex items-center text-xs text-gray-500">
                            <span>Used: PKR {{ number_format($wallet->spent_amount, 2) }}</span>
                            <span class="mx-2">•</span>
                            <span>Total: PKR {{ number_format($wallet->assigned_amount, 2) }}</span>
                        </div>
                        @php
                            $percentage = $wallet->assigned_amount > 0 ? ($wallet->remaining_amount / $wallet->assigned_amount) * 100 : 0;
                            $colorClass = $percentage > 50 ? 'bg-green-500' : ($percentage > 20 ? 'bg-yellow-500' : 'bg-red-500');
                        @endphp
                        <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $colorClass }} h-2 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @else
                    <p class="text-lg font-semibold text-red-600">No Active Wallet</p>
                    <p class="text-xs text-gray-500">Contact administrator for credit assignment</p>
                @endif
            </div>
        </div>
        
        <div class="flex flex-col space-y-2">
            @if($wallet && $wallet->is_active)
                @php
                    $percentage = $wallet->assigned_amount > 0 ? ($wallet->remaining_amount / $wallet->assigned_amount) * 100 : 0;
                @endphp
                @if($percentage < 20)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        Low Balance
                    </span>
                @elseif($percentage < 50)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Medium
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Good
                    </span>
                @endif
            @endif
            
            <a href="{{ route('deposit-request.create') }}" 
               class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Request Credits
            </a>
        </div>
    </div>
    
    @if($wallet && $wallet->is_active && $wallet->remaining_amount < ($wallet->assigned_amount * 0.2))
        <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Low Credit Balance</h3>
                    <div class="mt-1 text-sm text-yellow-700">
                        <p>Your credit balance is running low. Consider requesting more credits to continue using the system.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
// Auto-refresh credit balance every 30 seconds
setInterval(function() {
    fetch('{{ route("api.wallet.balance") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.balance) {
                // Update the balance display
                const balanceElement = document.querySelector('.credit-balance-widget .text-2xl');
                if (balanceElement) {
                    balanceElement.textContent = 'PKR ' + new Intl.NumberFormat().format(data.balance.remaining_amount);
                }
                
                // Update progress bar
                const progressBar = document.querySelector('.credit-balance-widget .h-2.rounded-full:not(.bg-gray-200)');
                if (progressBar && data.balance.assigned_amount > 0) {
                    const percentage = (data.balance.remaining_amount / data.balance.assigned_amount) * 100;
                    progressBar.style.width = percentage + '%';
                    
                    // Update color based on percentage
                    progressBar.className = progressBar.className.replace(/bg-(green|yellow|red)-500/, 
                        percentage > 50 ? 'bg-green-500' : (percentage > 20 ? 'bg-yellow-500' : 'bg-red-500')
                    );
                }
            }
        })
        .catch(error => console.log('Credit balance refresh failed:', error));
}, 30000);
</script>
@endif
@props(['operation' => 'this operation', 'cost' => 0, 'showBalance' => true])

@php
    $user = auth()->user();
    $wallet = $user ? $user->wallet : null;
    $isAdmin = $user && ($user->isAdmin() || $user->isSuperAdmin());
@endphp

@if(!$isAdmin && $user && $cost > 0)
<div class="credit-cost-info bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-3 flex-1">
            <h3 class="text-sm font-medium text-blue-800">Credit Cost Information</h3>
            <div class="mt-1 text-sm text-blue-700">
                <p>{{ ucfirst($operation) }} will cost <strong>PKR {{ number_format($cost, 2) }}</strong> from your credit balance.</p>
                @if($showBalance && $wallet && $wallet->is_active)
                    <p class="mt-1">
                        Current balance: <strong>PKR {{ number_format($wallet->remaining_amount, 2) }}</strong>
                        @if($wallet->remaining_amount >= $cost)
                            <span class="text-green-600 font-medium">✓ Sufficient</span>
                        @else
                            <span class="text-red-600 font-medium">✗ Insufficient</span>
                        @endif
                    </p>
                @endif
            </div>
        </div>
    </div>
    
    @if(!$wallet || !$wallet->is_active || $wallet->remaining_amount < $cost)
        <div class="mt-3 pt-3 border-t border-blue-200">
            <a href="{{ route('deposit-request.create') }}" 
               class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Request More Credits
            </a>
        </div>
    @endif
</div>
@endif
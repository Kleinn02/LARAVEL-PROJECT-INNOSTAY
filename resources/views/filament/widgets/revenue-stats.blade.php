<x-filament::widget>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Total Profit Card -->
        <div class="bg-white shadow rounded p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-semibold text-gray-800">₱{{ number_format($totalProfit, 2) }}</div>
                    <div class="text-sm text-gray-500">Total Profit</div>
                </div>
                <div class="text-green-500 text-sm font-medium">
                    +{{ $profitGrowth }}% ↑
                </div>
            </div>
        </div>

        <!-- Total Users Card -->
        <div class="bg-white shadow rounded p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-semibold text-gray-800">{{ number_format($totalUsers) }}</div>
                    <div class="text-sm text-gray-500">Total Users</div>
                </div>
                <div class="{{ $userGrowth >= 0 ? 'text-green-500' : 'text-red-500' }} text-sm font-medium">
                    {{ $userGrowth >= 0 ? '+' : '' }}{{ $userGrowth }}% {{ $userGrowth >= 0 ? '↑' : '↓' }}
                </div>
            </div>
        </div>
    </div>
</x-filament::widget>

<div class="p-4 bg-white dark:bg-gray-900 rounded shadow">
    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Recent Booking Notifications</h3>

    <div class="mt-4 space-y-4">
        @foreach($this->getUnreadNotifications() as $notification)
            <div
                wire:click="markAsRead('{{ $notification->id }}')"
                class="p-3 border rounded cursor-pointer bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition"
            >
                <div class="flex justify-between">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ $notification->message }}
                    </p>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $notification->created_at->diffForHumans() }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                    Booking ID: {{ $notification->booking_id }}
                </p>
            </div>
        @endforeach

        @if($this->getUnreadNotifications()->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">No unread notifications</p>
        @endif
    </div>
</div>

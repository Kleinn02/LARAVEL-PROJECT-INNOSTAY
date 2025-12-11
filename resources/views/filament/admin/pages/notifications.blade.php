<x-filament-panels::page>
    <x-filament-panels::header>
        <x-slot name="heading">
            Booking Notifications
        </x-slot>
    </x-filament-panels::header>

    <div class="space-y-4">
        {{-- Controls: Mark All & Filter --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <button
                wire:click="markAllAsRead"
                class="px-4 py-2 bg-primary-600 text-white text-sm rounded hover:bg-primary-700 transition-colors duration-150 w-full sm:w-auto"
            >
                Mark All as Read
            </button>

            <!-- <div class="flex items-center ">
                <input 
                    type="checkbox" 
                    wire:model="unreadOnly" 
                    id="unreadOnly" 
                    class="rounded text-primary-600"
                >
                <label for="unreadOnly" class="text-sm text-center text-gray-300">
                    Show only unread
                </label>
            </div> -->
        </div>

        {{-- Notification List --}}
        @forelse($this->notifications as $notification)
            <div class="p-4 border rounded-lg transition-colors duration-200 {{ $notification->is_read ? 'bg-gray-800' : 'bg-green-600' }}">
                <div class="flex justify-between">
                    <div>
                        <p class="font-medium text-white">
                            {{ $notification->booking->guest_name ?? 'Guest' }}
                        </p>
                        <p class="text-sm text-gray-400">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @if (!$notification->is_read)
                        <button
                            wire:click="markAsRead('{{ $notification->id }}')"
                            class="text-sm text-blue-400 hover:text-blue-600 transition"
                        >
                            Mark as read
                        </button>
                    @endif
                </div>
                <p class="mt-1 text-sm text-gray-300">
                    {{ $notification->message }}
                </p>
            </div>

        @empty
            <div class="text-center py-12 text-gray-500">
                @if ($unreadOnly)
                    No unread notifications! 🎉
                @else
                    No notifications found.
                @endif
            </div>
        @endforelse

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $this->notifications->links() }}
        </div>
    </div>

    {{-- Toast Notification --}}
    <div 
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="
            message = $event.detail.message;
            type = $event.detail.type;
            show = true;
            setTimeout(() => show = false, 3000);
        "
        x-show="show"
        x-transition
        class="fixed bottom-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow-lg text-sm"
        x-text="message"
        style="display: none;"
    ></div>
</x-filament-panels::page>

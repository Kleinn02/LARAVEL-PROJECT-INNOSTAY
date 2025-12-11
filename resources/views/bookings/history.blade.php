<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('My Bookings') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-600 text-white p-3 rounded shadow mb-5 mx-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-7xl mx-auto py-10 px-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($bookings as $booking)
            <div class="bg-gray-800 rounded-xl shadow-md p-5 border border-gray-700 hover:shadow-lg transition">
                
                {{-- Room Image --}}
                    @php
                        $imagePath = optional($booking->room->roomImages->first())->image_path;
                    @endphp

                    @if($imagePath)
                        <img src="{{ asset('storage/room-images/' . $imagePath) }}" 
                            alt="{{ $booking->room->name }}" 
                            class="w-full h-60 object-cover rounded mb-3">
                    @endif

                    {{-- Room Name --}}
                    <h2 class="text-white text-xl font-semibold mb-1">
                        {{ $booking->room->name ?? 'N/A' }}
                    </h2>

                    {{-- Room Type --}}
                    <p class="text-sm text-gray-300 mb-1"><strong>Type:</strong> {{ ucfirst($booking->room->type ?? 'N/A') }}</p>

                    {{-- Room Price --}}
                    <p class="text-sm text-gray-300 mb-1"><strong>Price:</strong> ₱{{ number_format($booking->room->price ?? 0, 2) }}</p>

                    {{-- Room Description --}}
                    <p class="text-sm text-gray-300 mb-3"><strong>Description:</strong> {{ $booking->room->description ?? 'No description' }}</p>

                    {{-- Check-in / Check-out --}}
                    <p class="text-sm text-gray-300 mb-1"><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($booking->check_in_date)->format('F j, Y') }}</p>
                    <p class="text-sm text-gray-300 mb-1"><strong>Check-out:</strong> {{ \Carbon\Carbon::parse($booking->check_out_date)->format('F j, Y') }}</p>

                    {{-- Payment --}}
                    <p class="text-sm mt-2">
                        <strong class="text-white">Payment:</strong>
                        @if($booking->payment && $booking->payment->status === 'paid')
                            <span class="text-green-400 font-semibold">Paid (₱{{ number_format($booking->payment->amount, 2) }})</span>
                        @else
                            <span class="text-red-400 font-semibold">Pending</span>
                        @endif
                    </p>

                {{-- Booking Date --}}
                <p class="text-sm text-gray-400 italic">
                    Booked on {{ $booking->created_at->format('F j, Y g:i A') }}
                </p>
            </div>
        @empty
            <div class="col-span-full text-white text-center text-lg">
                You have no bookings yet.
            </div>
        @endforelse
    </div>
</x-app-layout>

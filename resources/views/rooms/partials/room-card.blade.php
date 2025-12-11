<!-- resources/views/partials/room-card.blade.php -->
<div class="h-[490px] bg-gray-800 rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-105">
    @php
        $imagePath = $room->images->first()?->image_path ?? $room->image;
    @endphp

    <img 
        src="{{ asset('storage/room-images/' . $imagePath) }}" 
        alt="{{ $room->name }}" 
        class="w-full h-60 object-cover">

    <div class="p-5 text-white">
        <h2 class="text-xl font-semibold">{{ $room->name }}</h2>
        <p class="capitalize">{{ $room->roomType->name ?? 'N/A' }}</p>
        <p class="text-lg text-green-400 font-bold mt-2">₱{{ number_format($room->price, 2) }}</p>
        <p class="text-sm mt-1">{{ $room->description }}</p>
        
        <p class="mt-2">
            Status: 
            @if($room->status === 'booked')
                <span class="text-red-500 font-semibold">Booked</span>
            @else
                <span class="text-green-500 font-semibold">Available</span>
            @endif
        </p>

        <button 
            onclick="{{ $room->status === 'booked' ? '' : 'openRoomBookingModal(' . $room->id . ')' }}"
            class="mt-4 inline-block px-4 py-2 rounded text-white transition 
                {{ $room->status === 'booked' ? 'bg-gray-500 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700' }}"
            {{ $room->status === 'booked' ? 'disabled title=This+room+is+already+booked' : '' }}>
            {{ $room->status === 'booked' ? 'Unavailable' : 'Book Now' }}
        </button>
    </div>
</div>

<!-- ✅ Success Modal -->
<div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm w-full text-center animate-fade-in">
        <h2 class="text-2xl font-bold text-green-600 mb-4">Booking Confirmed!</h2>
        <p class="text-gray-700 mb-6">Your room has been successfully booked and paid.</p>
        <button onclick="closeSuccessModal()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
            Close
        </button>
    </div>
</div>

@auth
    @include('rooms.partials.booking-modal')
@endauth

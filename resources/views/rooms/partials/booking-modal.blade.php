<!-- resources/views/rooms/partials/booking-modal.blade.php -->
<div id="bookingModal-{{ $room->id }}" 
     class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm hidden">

    <div id="bookingBox-{{ $room->id }}"
         class="booking-content relative bg-gray-900 text-white rounded-lg shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 opacity-0">
        
        <button onclick="closeRoomBookingModal({{ $room->id }})"
                class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-xl font-bold">
            &times;
        </button>

        <h1 class="text-2xl font-bold mb-4">Book {{ $room->name }}</h1>
        @php
            $imagePath = $room->images->first()?->image_path ?? $room->image;
        @endphp

        <img 
            src="{{ asset('storage/room-images/' . $imagePath) }}" 
            alt="{{ $room->name }}" 
            class="w-full h-60 object-cover">    
            
        <form method="POST" action="{{ route('booking.submit', $room->id) }}">
            @csrf
            <input type="hidden" name="amount" value="{{ $room->price }}">

            <div class="mb-4">
                <label class="block mb-1">Your Name</label>
                <input type="text" name="name" value="{{ Auth::user()?->name }}"
                       class="w-full p-2 rounded bg-gray-800 border border-gray-700 text-white" required>
            </div>

           <div class="mb-4">
                <label class="block mb-1">Check-in Date</label>
                <input id="checkInDate-{{ $room->id }}" type="datetime-local" name="check_in_date"
                    min="{{ now()->format('Y-m-d\TH:i') }}"
                    class="w-full p-2 rounded bg-gray-800 border border-gray-700 text-white" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Check-out Date</label>
                <input id="checkOutDate-{{ $room->id }}" type="datetime-local" name="check_out_date"
                    min="{{ now()->addDay()->format('Y-m-d\TH:i') }}"
                    class="w-full p-2 rounded bg-gray-800 border border-gray-700 text-white" required>
            </div>

            <button type="button" 
                    onclick="proceedToPayment({{ $room->id }})"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md transition">
                Proceed to Payment
            </button>

        </form>
    </div>
</div>

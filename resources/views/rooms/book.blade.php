<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book Room') }}
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-gray-900 text-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Book {{ $room->name }}</h1>

    @php
            $imagePath = $room->images->first()?->image_path ?? $room->image;
    @endphp

        <img 
            src="{{ asset('storage/room-images/' . $imagePath) }}" 
            alt="{{ $room->name }}" 
            class="w-full h-60 object-cover">

        <p>Type: <strong>{{ ucfirst($room->type) }}</strong></p>
        <p>Price: <strong>₱{{ number_format($room->price, 2) }}</strong></p>
        <p class="mb-4">Description: {{ $room->description }}</p>

        <form method="POST" action="{{ route('booking.submit', $room->id) }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Your Name</label>
                <input type="text" name="name" class="w-full p-2 rounded bg-gray-800 border border-gray-700 text-white" required>
            </div>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">Confirm Booking</button>
        </form>
    </div>
</x-app-layout>

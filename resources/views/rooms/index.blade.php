<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Available Rooms') }}
        </h2>
    </x-slot>

    {{-- Room Filter --}}
    <div class="max-w-7xl mx-auto px-4 pt-8 pb-4">
        <form method="GET" action="{{ route('rooms.index') }}" class="flex flex-wrap items-center gap-4 bg-gray-800 p-4 rounded-xl shadow-md">
            <label for="type" class="text-white font-medium">Filter by Room Type:</label>
            
            <select name="type" id="type" onchange="this.form.submit()"
                class="bg-gray-900 text-white border border-gray-700 rounded px-5 py-2 min-w-[180px] focus:outline-none focus:ring focus:ring-indigo-500">
                <option value="">All</option>
                <option value="Single" {{ request('type') == 'Single' ? 'selected' : '' }}>Single</option>
                <option value="Family" {{ request('type') == 'Family' ? 'selected' : '' }}>Family</option>
                <option value="VIP" {{ request('type') == 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
            
            @if(request('type'))
                <a href="{{ route('rooms.index') }}" 
                class="ml-auto bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>


    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 px-4 pt-6 pb-10 bg-gray-900 min-h-screen">
        @forelse($rooms as $room)
            @include('rooms.partials.room-card', ['room' => $room]) <!-- Room card -->
            @include('rooms.partials.booking-modal', ['room' => $room]) <!-- Booking modal per room -->
        @empty
            <div class="text-center col-span-full text-yellow-400 font-semibold text-lg">
                🚧 Under Construction: 
                @if(request('type'))
                    No {{ request('type') }} rooms available.
                @else
                    No rooms available at the moment.
                @endif
            </div>
        @endforelse
    </div>

    @include('partials.payment-modal') <!-- Shared payment modal for all rooms -->
</x-app-layout>


<script>
    // Make rooms available globally
    const rooms = @json($rooms->keyBy('id'));

    function openRoomBookingModal(roomId) {
        const modal = document.getElementById(`bookingModal-${roomId}`);
        const box = document.getElementById(`bookingBox-${roomId}`);
        modal.classList.remove('hidden');
        setTimeout(() => {
            box.classList.remove('scale-95', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function validateAndProceed(roomId) {
        const checkIn = document.getElementById(`checkInDate-${roomId}`).value;
        const checkOut = document.getElementById(`checkOutDate-${roomId}`).value;

        if (!checkIn || !checkOut) {
            alert("Please fill in both check-in and check-out dates.");
            return;
        }

        if (new Date(checkOut) <= new Date(checkIn)) {
            alert("Check-out must be after check-in.");
            return;
        }

        // Submit the form
        document.querySelector(`#bookingModal-${roomId} form`).submit();
    }

    function closeRoomBookingModal(roomId) {
        const modal = document.getElementById(`bookingModal-${roomId}`);
        const box = document.getElementById(`bookingBox-${roomId}`);
        box.classList.add('scale-95', 'opacity-0');
        box.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // New: Proceed to Payment after validation
    function proceedToPayment(roomId) {
        const checkIn = document.getElementById(`checkInDate-${roomId}`).value;
        const checkOut = document.getElementById(`checkOutDate-${roomId}`).value;

        if (!checkIn || !checkOut) {
            alert("Please fill in both check-in and check-out dates.");
            return;
        }

        if (new Date(checkOut) <= new Date(checkIn)) {
            alert("Check-out must be after check-in.");
            return;
        }

        // Copy values into payment modal hidden inputs
        document.getElementById('payment-check-in-date').value = checkIn;
        document.getElementById('payment-check-out-date').value = checkOut;
        document.getElementById('payment-room-id').value = roomId;

        if (rooms[roomId]) {
            document.getElementById('payment-amount').value = rooms[roomId].price;
        }

        // Close booking modal
        closeRoomBookingModal(roomId);

        // Open payment modal
        openPaymentModal(roomId, roomId); // Temporarily using roomId as bookingId
    }

    function openPaymentModal(roomId, amount, bookingId = null) {
        document.getElementById('paymentModal').classList.remove('hidden');
        document.getElementById('payment-room-id').value = roomId;
        document.getElementById('payment-amount').value = amount;

        if (bookingId) {
            document.getElementById('payment-booking-id').value = bookingId;
        }
        // Set payment amount from rooms array
        const amountInput = document.getElementById('payment-amount');
        if (amountInput && rooms[roomId]) {
            amountInput.value = rooms[roomId].price;
        } else {
            amountInput.value = '';
        }

        // Blur booking modal
        const bookingBox = document.getElementById(`bookingBox-${roomId}`);
        if (bookingBox) {
            bookingBox.classList.add('blur-sm', 'pointer-events-none');
        }

        // Set hidden booking_id input
        const bookingInput = document.getElementById('booking_id');
        if (bookingInput) {
            bookingInput.value = bookingId;
        }

        // Show payment modal
        const paymentModal = document.getElementById('paymentModal');
        const paymentBox = paymentModal.querySelector('.transform');

        paymentModal.classList.remove('hidden');
        setTimeout(() => {
            paymentBox.classList.remove('scale-95', 'opacity-0');
            paymentBox.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closePaymentModal() {
        const paymentModal = document.getElementById('paymentModal');
        const paymentBox = paymentModal.querySelector('.transform');

        paymentBox.classList.add('scale-95', 'opacity-0');
        paymentBox.classList.remove('scale-100', 'opacity-100');

        setTimeout(() => {
            paymentModal.classList.add('hidden');

            // Remove blur from all booking modals
            document.querySelectorAll('.booking-content').forEach(el => {
                el.classList.remove('blur-sm', 'pointer-events-none');
            });
        }, 300);
    }

    // Payment method field toggle
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form[action="{{ route('payment.handle') }}"]');
        const paymentMethod = document.getElementById('payment_method');

        const fieldGroups = {
            card: [], // No required fields now
            ewallet: ['ewallet_id'],
            bank: ['bank_name', 'account_number'],
        };

        function toggleFields(method) {
            // Hide all
            document.getElementById('card-fields').classList.add('hidden');
            document.getElementById('ewallet-fields').classList.add('hidden');
            document.getElementById('bank-fields').classList.add('hidden');

            // Show selected
            if (method && document.getElementById(`${method}-fields`)) {
                document.getElementById(`${method}-fields`).classList.remove('hidden');
            }

            // Remove requireds from all
            Object.values(fieldGroups).flat().forEach(id => {
                const el = document.getElementById(id);
                if (el) el.removeAttribute('required');
            });

            // Add required to current method fields
            if (fieldGroups[method]) {
                fieldGroups[method].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.setAttribute('required', 'true');
                });
            }
        }

        function validateFields() {
            const method = paymentMethod.value;
            const errors = [];

            if (!method) {
                errors.push("Please select a payment method.");
            }

            if (fieldGroups[method]) {
                fieldGroups[method].forEach(id => {
                    const el = document.getElementById(id);
                    if (el && !el.value.trim()) {
                        const label = document.querySelector(`label[for="${id}"]`)?.innerText || id;
                        errors.push(`${label} is required.`);
                    }
                });
            }

            return errors;
        }

        toggleFields(paymentMethod.value); // on page load
        paymentMethod.addEventListener('change', () => toggleFields(paymentMethod.value));

        form.addEventListener('submit', function (e) {
            const errors = validateFields();
            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join('\n'));
            }
        });
    });

</script>

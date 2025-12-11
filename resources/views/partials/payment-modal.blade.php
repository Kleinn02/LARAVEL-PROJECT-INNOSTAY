<!-- Shared payment modal -->
<div id="paymentModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm hidden">
    <div class="relative bg-gray-900 rounded-lg shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 opacity-0">
        <button onclick="closePaymentModal()" class="absolute top-3 right-3 text-gray-500 hover:text-black text-xl">&times;</button>
        <h2 class="text-xl font-bold text-white mb-4">Payment Information</h2>
        
        <!-- Payment form here -->
        <form method="POST" action="{{ route('payment.handle') }}" novalidate class="space-y-4">
            @csrf
            {{-- Hidden Room ID --}}
                <input type="hidden" id="payment-room-id" name="room_id" />
                <input type="hidden" id="payment-check-in-date" name="check_in_date">
                <input type="hidden" id="payment-check-out-date"name="check_out_date">

            {{-- Payment Method --}}
            <div>
                <label for="payment_method" class="block text-sm font-medium text-white">Payment Method</label>
                <select id="payment_method" name="payment_method" required
                    class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="" disabled selected>Select Payment Method</option>
                    <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                    <option value="ewallet" {{ old('payment_method') == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                </select>
            </div>

            {{-- Card/Debit Fields --}}
            <div id="card-fields" class="space-y-4 hidden">
                <div>
                    <label for="card_number" class="block text-sm font-medium text-white">Card Number</label>
                    <input type="text" id="card_number" name="card_number" maxlength="19" required
                        class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div>
                    <label for="cvv" class="block text-sm font-medium text-white">CVV</label>
                    <input type="text" id="cvv" name="cvv" maxlength="4"
                        class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />
                </div>
            </div>

            {{-- E-Wallet Fields --}}
            <div id="ewallet-fields" class="space-y-2 hidden">
                <label for="ewallet_id" class="block text-sm font-medium text-white">E-Wallet ID</label>
                <input type="text" id="ewallet_id" name="ewallet_id" value="{{ old('ewallet_id') }}"
                    class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />
            </div>

            {{-- Bank Transfer Fields --}}
            <div id="bank-fields" class="space-y-2 hidden">
                <label for="bank_name" class="block text-sm font-medium text-white">Bank Name</label>
                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}"
                    class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />

                <label for="account_number" class="block text-sm font-medium text-white">Account Number</label>
                <input type="text" id="account_number" name="account_number" value="{{ old('account_number') }}"
                    class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />
            </div>

            {{-- Amount --}}
            <div>
                <label for="amount" class="block text-sm font-medium text-white">Amount (₱)</label>
                <input 
                    type="number" 
                    step="0.01" 
                    id="payment-amount" 
                    name="amount" 
                    required 
                    readonly 
                    class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-300 px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 cursor-not-allowed" 
                />
            </div>

            {{-- Submit Button --}}
            <div class="flex text-center text-yellow-500 text-sm mb-4">
                ⚠️ Please note: All bookings are final. No cancellations or refunds allowed.
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md transition">Confirm Booking</button>
            </div>

            {{-- Success/Error Messages --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-800 px-4 py-2 rounded-md text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>
</div>

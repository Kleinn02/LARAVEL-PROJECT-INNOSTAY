<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hotel Payment</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f8fa;
            margin: 0; padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .booking-container {
            text-align: center;
            background: white;
            padding: 3rem 4rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            border-radius: 12px;
            max-width: 480px;
        }
        .booking-container h1 {
            margin-bottom: 0.5rem;
            color: #004080;
        }
        .booking-container p {
            color: #555;
            margin-bottom: 2rem;
        }
        .btn-open-modal {
            background-color: #007acc;
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            font-size: 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-open-modal:hover {
            background-color: #005fa3;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal {
            background: white;
            padding: 2.5rem 3rem;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
            max-width: 420px;
            width: 90%;
            position: relative;
            animation: fadeScaleIn 0.3s ease forwards;
        }
        @keyframes fadeScaleIn {
            0% {
                transform: scale(0.85);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal h2 {
            margin-top: 0;
            margin-bottom: 1.5rem;
            color: #004080;
            text-align: center;
        }

        .close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.6rem;
            cursor: pointer;
            color: #666;
            transition: color 0.2s;
        }
        .close-btn:hover {
            color: #000;
        }

        form label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 600;
            color: #333;
        }
        form input[type="text"],
        form input[type="number"],
        form select {
            width: 100%;
            padding: 0.45rem 0.7rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form select:focus {
            border-color: #007acc;
            outline: none;
        }
        form button[type="submit"] {
            width: 100%;
            padding: 0.75rem;
            background-color: #007acc;
            border: none;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        form button[type="submit"]:hover {
            background-color: #005fa3;
        }

        .error-messages {
            padding: 0.75rem;
            background-color: #ffebe8;
            border: 1px solid #dd3c10;
            border-radius: 6px;
            color: #dd3c10;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        #ewallet-fields,
        #bank-fields {
            margin-top: 1rem;
        }

        #ewallet-fields label,
        #bank-fields label {
            font-weight: 600;
            color: #333;
        }

        #ewallet-fields input,
        #bank-fields input {
            width: 100%;
            padding: 0.45rem 0.7rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        #ewallet-fields input:focus,
        #bank-fields input:focus {
            border-color: #007acc;
            outline: none;
        }
    </style>
</head>
<body>

<div class="booking-container">
    <h1>Hotel Booking</h1>
    <p>Book your stay at our beautiful hotel. Click below to make a payment securely.</p>
    <button class="btn-open-modal" id="openModalBtn">Make Payment</button>
    @if(session('success'))
        <div style="margin-top: 1.5rem; color: #1a7f1a; font-weight: 600;">{{ session('success') }}</div>
    @endif
</div>

<div class="modal-overlay" id="paymentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal">
        <button class="close-btn" aria-label="Close modal" id="closeModalBtn">&times;</button>
        <h2 id="modalTitle">Payment Information</h2>

        @if ($errors->any())
            <div class="error-messages">
                <ul style="margin:0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('payment') }}" novalidate>
            @csrf

            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method" required>
                <option value="" disabled selected>Select Payment Method</option>
                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                <option value="ewallet" {{ old('payment_method') == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
            </select>

            <div id="card-fields">
                <label for="name">Cardholder Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required />

                <label for="card_number">Card Number</label>
                <input type="text" id="card_number" name="card_number" value="{{ old('card_number') }}" maxlength="19" required />

                <label for="expiry_month">Expiry Month</label>
                <select id="expiry_month" name="expiry_month" required>
                    <option value="" disabled selected>Month</option>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ old('expiry_month') == $m ? 'selected' : '' }}>{{ sprintf("%02d", $m) }}</option>
                    @endfor
                </select>

                <label for="expiry_year">Expiry Year</label>
                <select id="expiry_year" name="expiry_year" required>
                    <option value="" disabled selected>Year</option>
                    @php $year = now()->year; @endphp
                    @for ($y = $year; $y <= $year + 10; $y++)
                        <option value="{{ $y }}" {{ old('expiry_year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <label for="cvv">CVV</label>
                <input type="text" id="cvv" name="cvv" value="{{ old('cvv') }}" maxlength="4" required />
            </div>

            <div id="ewallet-fields" style="display: none;">
                <label for="ewallet_id">E-Wallet ID</label>
                <input type="text" id="ewallet_id" name="ewallet_id" value="{{ old('ewallet_id') }}">
            </div>

            <div id="bank-fields" style="display: none;">
                <label for="bank_name">Bank Name</label>
                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}">

                <label for="account_number">Account Number</label>
                <input type="text" id="account_number" name="account_number" value="{{ old('account_number') }}">
            </div>

            <label for="amount">Amount (USD)</label>
            <input type="number" step="0.01" id="amount" name="amount" value="{{ old('amount') }}" required />

            <button type="submit">Pay Now</button>
        </form>

    </div>
</div>

<script>
    const paymentMethod = document.getElementById('payment_method');
    const cardFields = document.getElementById('card-fields');
    const ewalletFields = document.getElementById('ewallet-fields');
    const bankFields = document.getElementById('bank-fields');

    function togglePaymentFields() {
        const method = paymentMethod.value;
        cardFields.style.display = method === 'card' ? 'block' : 'none';
        ewalletFields.style.display = method === 'ewallet' ? 'block' : 'none';
        bankFields.style.display = method === 'bank' ? 'block' : 'none';
    }

    paymentMethod.addEventListener('change', togglePaymentFields);
    document.addEventListener('DOMContentLoaded', togglePaymentFields);

    // Modal toggling
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const paymentModal = document.getElementById('paymentModal');

    openModalBtn.addEventListener('click', () => {
        paymentModal.style.display = 'flex';
    });

    closeModalBtn.addEventListener('click', () => {
        paymentModal.style.display = 'none';
    });

    window.addEventListener('click', (event) => {
        if (event.target === paymentModal) {
            paymentModal.style.display = 'none';
        }
    });
</script>

</body>
</html>

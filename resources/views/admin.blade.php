<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hotel Admin Dashboard - ReserveRendezvouz</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
  <div class="min-h-screen flex flex-col md:flex-row">
    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-gray-800 p-5 flex-shrink-0">
      <h1 class="text-2xl font-bold mb-8">ReserveRendezvouz</h1>
      <nav class="space-y-4">
        <a href="#" class="flex items-center gap-2 hover:text-yellow-400" id="dashboardLink"><i class="fas fa-home"></i> Dashboard</a>
        <a href="#" class="flex items-center gap-2 hover:text-yellow-400" id="bookingsLink"><i class="fas fa-book"></i> Bookings</a>
        <a href="#" class="flex items-center gap-2 hover:text-yellow-400" id="roomsLink"><i class="fas fa-door-open"></i> Rooms</a>
        <a href="#" class="flex items-center gap-2 hover:text-yellow-400" id="guestsLink"><i class="fas fa-users"></i> Guests</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-4 sm:p-6 md:p-8 overflow-x-auto" id="mainContent">
      <!-- Dashboard Section -->
      <section id="dashboardSection">
        <h2 class="text-3xl font-bold mb-6">Dashboard</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div class="bg-gray-800 rounded-lg p-6 shadow">
            <div class="text-xl font-semibold mb-2">Total Bookings</div>
            <div class="text-3xl font-bold">128</div>
          </div>
          <div class="bg-gray-800 rounded-lg p-6 shadow">
            <div class="text-xl font-semibold mb-2">Available Rooms</div>
            <div class="text-3xl font-bold">24</div>
          </div>
          <div class="bg-gray-800 rounded-lg p-6 shadow">
            <div class="text-xl font-semibold mb-2">Total Guests</div>
            <div class="text-3xl font-bold">310</div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="bg-gray-800 rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4">Recent Bookings</h3>
            <ul class="space-y-3">
              <li class="flex justify-between border-b border-gray-700 pb-2">
                <span>Juan Dela Cruz</span>
                <span class="text-green-400">Deluxe - Confirmed</span>
              </li>
              <li class="flex justify-between border-b border-gray-700 pb-2">
                <span>Maria Clara</span>
                <span class="text-yellow-400">Standard - Pending</span>
              </li>
            </ul>
          </div>
          <div class="bg-gray-800 rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4">Room Occupancy</h3>
            <div class="space-y-2">
              <div class="flex justify-between"><span>Occupied</span><span>56</span></div>
              <div class="flex justify-between"><span>Available</span><span>24</span></div>
              <div class="flex justify-between"><span>Maintenance</span><span>5</span></div>
            </div>
          </div>
        </div>
      </section>

      <!-- Booking Section (Read-Only) -->
      <section id="bookingSection" class="hidden mt-12 bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-2xl font-semibold mb-4">Bookings</h3>
        <table class="w-full text-left">
          <thead class="bg-gray-700">
            <tr>
              <th class="p-3">Guest Name</th>
              <th class="p-3">Room #</th>
              <th class="p-3">Check-in</th>
              <th class="p-3">Check-out</th>
              <th class="p-3">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b border-gray-700">
              <td class="p-3">Juan Dela Cruz</td>
              <td class="p-3">201</td>
              <td class="p-3">2025-05-01</td>
              <td class="p-3">2025-05-05</td>
              <td class="p-3 text-green-400">Confirmed</td>
            </tr>
            <tr class="border-b border-gray-700">
              <td class="p-3">Maria Clara</td>
              <td class="p-3">305</td>
              <td class="p-3">2025-05-03</td>
              <td class="p-3">2025-05-07</td>
              <td class="p-3 text-yellow-400">Pending</td>
            </tr>
          </tbody>
        </table>
      </section>

      <!-- Room Management Section -->
      <section id="roomManagementSection" class="hidden mt-12 bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-2xl font-semibold mb-4">Room Management</h3>
        <form id="roomForm" class="space-y-4 mb-6">
          <input type="text" id="roomNumber" placeholder="Room Number" class="w-full p-3 rounded-lg bg-gray-700" required />
          <select id="roomType" class="w-full p-3 rounded-lg bg-gray-700" required>
            <option value="">Room Type</option>
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Suite">Suite</option>
          </select>
          <select id="roomStatus" class="w-full p-3 rounded-lg bg-gray-700" required>
            <option value="">Status</option>
            <option value="Available">Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Maintenance">Maintenance</option>
          </select>
          <input type="number" id="roomPrice" placeholder="Price ($)" class="w-full p-3 rounded-lg bg-gray-700" required />
          <input type="file" id="roomImage" accept="image/*" class="w-full p-3 rounded-lg bg-gray-700" required />
          <button type="submit" class="w-full bg-yellow-400 p-3 rounded-lg text-gray-900">Add Room</button>
        </form>
        <table id="roomTable" class="w-full text-left">
          <thead class="bg-gray-700">
            <tr>
              <th class="p-3">Room #</th>
              <th class="p-3">Type</th>
              <th class="p-3">Status</th>
              <th class="p-3">Price</th>
              <th class="p-3">Image</th>
              <th class="p-3">Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </section>

      <!-- Guest Info Section (Read-Only) -->
      <section id="guestsSection" class="hidden mt-12 bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-2xl font-semibold mb-4">Guests</h3>
        <table class="w-full text-left">
          <thead class="bg-gray-700">
            <tr>
              <th class="p-3">Name</th>
              <th class="p-3">Room #</th>
              <th class="p-3">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b border-gray-700">
              <td class="p-3">Juan Dela Cruz</td>
              <td class="p-3">201</td>
              <td class="p-3 text-green-400">Checked In</td>
            </tr>
            <tr class="border-b border-gray-700">
              <td class="p-3">Maria Clara</td>
              <td class="p-3">305</td>
              <td class="p-3 text-yellow-400">Pending</td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>

  <script>
    const dashboardLink = document.getElementById('dashboardLink');
    const bookingsLink = document.getElementById('bookingsLink');
    const roomsLink = document.getElementById('roomsLink');
    const guestsLink = document.getElementById('guestsLink');
    const dashboardSection = document.getElementById('dashboardSection');
    const bookingSection = document.getElementById('bookingSection');
    const roomManagementSection = document.getElementById('roomManagementSection');
    const guestsSection = document.getElementById('guestsSection');

    dashboardLink.addEventListener('click', () => {
      dashboardSection.classList.remove('hidden');
      bookingSection.classList.add('hidden');
      roomManagementSection.classList.add('hidden');
      guestsSection.classList.add('hidden');
    });

    bookingsLink.addEventListener('click', () => {
      dashboardSection.classList.add('hidden');
      bookingSection.classList.remove('hidden');
      roomManagementSection.classList.add('hidden');
      guestsSection.classList.add('hidden');
    });

    roomsLink.addEventListener('click', () => {
      dashboardSection.classList.add('hidden');
      bookingSection.classList.add('hidden');
      roomManagementSection.classList.remove('hidden');
      guestsSection.classList.add('hidden');
    });

    guestsLink.addEventListener('click', () => {
      dashboardSection.classList.add('hidden');
      bookingSection.classList.add('hidden');
      roomManagementSection.classList.add('hidden');
      guestsSection.classList.remove('hidden');
    });

    const roomForm = document.getElementById('roomForm');
    const roomTableBody = document.querySelector('#roomTable tbody');
    let editingRow = null;

    roomForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const roomNumber = document.getElementById('roomNumber').value;
      const roomType = document.getElementById('roomType').value;
      const roomStatus = document.getElementById('roomStatus').value;
      const roomPrice = document.getElementById('roomPrice').value;
      const roomImageInput = document.getElementById('roomImage');
      const imageFile = roomImageInput.files[0];

      if (imageFile) {
        const reader = new FileReader();
        reader.onload = function (e) {
          const imageURL = e.target.result;

          if (editingRow) {
            updateRow(editingRow, roomNumber, roomType, roomStatus, roomPrice, imageURL);
            editingRow = null;
          } else {
            addRoomToTable(roomNumber, roomType, roomStatus, roomPrice, imageURL);
          }

          roomForm.reset();
        };
        reader.readAsDataURL(imageFile);
      } else {
        alert("Please select an image.");
      }
    });

    function addRoomToTable(number, type, status, price, img) {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td class="p-3">${number}</td>
        <td class="p-3">${type}</td>
        <td class="p-3">${status}</td>
        <td class="p-3">$${price}</td>
        <td class="p-3"><img src="${img}" class="room-img" style="width: 80px; height: 60px; object-fit: cover;" /></td>
        <td class="p-3">
          <button class="edit-btn bg-yellow-500 p-2 rounded">Edit</button>
          <button class="delete-btn bg-red-500 p-2 rounded">Delete</button>
        </td>
      `;
      roomTableBody.appendChild(row);
    }

    function updateRow(row, number, type, status, price, img) {
      row.children[0].textContent = number;
      row.children[1].textContent = type;
      row.children[2].textContent = status;
      row.children[3].textContent = `$${price}`;
      row.children[4].innerHTML = `<img src="${img}" class="room-img" style="width: 80px; height: 60px; object-fit: cover;" />`;
    }

    roomTableBody.addEventListener('click', function (e) {
      const row = e.target.closest('tr');

      if (e.target.classList.contains('delete-btn')) {
        row.remove();
      }

      if (e.target.classList.contains('edit-btn')) {
        document.getElementById('roomNumber').value = row.children[0].textContent;
        document.getElementById('roomType').value = row.children[1].textContent;
        document.getElementById('roomStatus').value = row.children[2].textContent;
        document.getElementById('roomPrice').value = row.children[3].textContent.replace('$', '');
        editingRow = row;
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  </script>
</body>
</html>
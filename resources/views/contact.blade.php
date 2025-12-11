<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Modal - InnoStay</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: transparent;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      overflow: hidden;
    }
    .modal-content {
      border-radius: 16px;
      backdrop-filter: blur(6px);
    }
    .modal-header {
      background-color: #226f54;
      color: white;
    }
    .contact-info {
      background: linear-gradient(to bottom right, #226f54, #348153);
      color: white;
      border-radius: 12px;
      padding: 20px;
    }
    .contact-info a {
      color: #c0eaff;
      text-decoration: none;
    }
    .contact-info a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<!-- Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="contactModalLabel">Contact Us</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="col-md-12 contact-info">
          <h5>InnoStay Contact Info</h5>
          <p><strong>📍 Address:</strong><br>Purok 143 New Visayas, Panabo City,<br>Davao del Norte 8105, Philippines</p>
          <p><strong>📞 Phone:</strong><br><a href="tel:+13051234567">+1 (305) 123-4567</a><br><a href="tel:+13059876543">+1 (305) 987-6543</a></p>
          <p><strong>✉️ Email:</strong><br><a href="mailto:info@innostay.com">info@innostay.com</a></p>
          <p><strong>⏰ Office Hours:</strong><br>Mon - Fri: 8:00 AM - 8:00 PM<br>Sat - Sun: 9:00 AM - 6:00 PM</p>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap & Modal JS -->
<!-- Bootstrap JS (including Popper) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
<script>
  function openModal() {
    var modal = new bootstrap.Modal(document.getElementById('contactModal'));
    modal.show();
  }

  function closeModal() {
    var modalEl = document.getElementById('contactModal');
    var modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) {
      modal.hide();
    }
  }
</script>

</body>
</html>

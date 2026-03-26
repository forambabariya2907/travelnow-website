<!DOCTYPE html>
<html>
<head>
  <title>Trip Booking</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
      url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      font-family: Arial, sans-serif;
    }

    .form-box {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px;
      color: white;
      box-shadow: 0 8px 32px rgba(0,0,0,0.3);
      margin-top: 50px;
    }

    .form-box h3 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: bold;
    }

    .form-control {
      border-radius: 8px;
      border: none;
    }

    .btn-custom {
      background: linear-gradient(45deg, #ff6b6b, #ff4757);
      color: white;
      font-weight: bold;
      border-radius: 30px;
      padding: 10px;
      transition: 0.3s;
    }

    .btn-custom:hover {
      transform: scale(1.05);
    }

    footer {
      color: white;
      text-align: center;
      margin-top: 30px;
      padding: 15px;
    }
  </style>
</head>

<body>

<?php
// Get destination from URL
$place = isset($_GET['place']) ? $_GET['place'] : "Goa";
?>

<div class="container">
  <div class="form-box col-md-8 mx-auto">

    <h3><i class="fa-solid fa-plane-departure"></i> Book Your Dream Trip</h3>

    <form method="POST" action="process.php">

      <!-- Destination -->
      <label><i class="fa-solid fa-location-dot"></i> Destination</label>
      <input type="text" name="place" class="form-control mb-3"
             value="<?php echo $place; ?>" readonly>

      <!-- Name -->
      <label><i class="fa-solid fa-user"></i> Your Name</label>
      <input type="text" name="name" class="form-control mb-3"
             placeholder="Enter your name" required>

      <!-- Email -->
      <label><i class="fa-solid fa-envelope"></i> Email</label>
      <input type="email" name="email" class="form-control mb-3"
             placeholder="Enter your email" required>

      <!-- Phone -->
      <label><i class="fa-solid fa-phone"></i> Phone</label>
      <input type="text" name="phone" class="form-control mb-3"
             placeholder="Enter phone number" required>

      <!-- Date -->
      <label><i class="fa-solid fa-calendar-days"></i> Travel Date</label>
      <input type="date" name="date" class="form-control mb-3" required>

      <!-- Persons -->
      <label><i class="fa-solid fa-users"></i> Number of People</label>
      <select name="persons" id="persons" class="form-control mb-3" required>
        <option value="1">1 Person</option>
        <option value="2">2 Persons</option>
        <option value="3">3 Persons</option>
        <option value="4">4 Persons</option>
        <option value="5">5 Persons</option>
      </select>

      <!-- Package -->
      <label><i class="fa-solid fa-gem"></i> Package Type</label>
      <select name="package" id="package" class="form-control mb-3">
        <option value="30000">Standard Package 30,000</option>
        <option value="50000">Premium Package 50,000</option>
        <option value="80000">Luxury Package 80,000</option>
      </select>

      <!-- Price -->
      <label>Price Per Person</label>
      <input type="text" id="price" name="price"
             class="form-control mb-3" readonly>

      <!-- Total -->
      <label>Total Amount</label>
      <input type="text" id="total" name="total"
             class="form-control mb-4" readonly>

      <button type="submit" class="btn btn-custom btn-block">
        Confirm Booking
      </button>

    </form>
  </div>
</div>

<footer>
  © 2026 TravelNow | All Rights Reserved
</footer>

<script>
function calculateTotal() {
  let price = $("#package").val();
  let persons = $("#persons").val();
  let total = price * persons;

  $("#price").val(" " + price);
  $("#total").val(" " + total);
}

$("#package, #persons").change(function(){
  calculateTotal();
});

// Run once when page loads
calculateTotal();
</script>

</body>
</html>
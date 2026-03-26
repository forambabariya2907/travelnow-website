<!DOCTYPE html>
<html>
<head>
  <title>Contact Us</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <div class="row">
   
    <!-- Contact Form -->
    <div class="col-md-7">
      <div class="form-box">
        <h3 class="mb-4">Contact Us</h3>

        <form method="POST">
          <input type="text" name="name" class="form-control mb-3"
                 placeholder="Your Name" required>

          <input type="email" name="email" class="form-control mb-3"
                 placeholder="Your Email" required>

          <input type="text" name="phone" class="form-control mb-3"
                 placeholder="Phone Number" required>

          <select name="subject" class="form-control mb-3">
            <option>General Inquiry</option>
            <option>Booking Support</option>
            <option>Payment Issue</option>
            <option>Feedback</option>
          </select>

          

          <button type="submit" class="btn btn-custom btn-block">
            Send Message
          </button>
        </form>

        <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
          echo "<div class='alert alert-success mt-3'>
                Thank you! We got your message.
                </div>";
        }
        ?>
      </div>
    </div>

    <!-- Contact Info -->
    <div class="col-md-5">
      <div class="form-box">
        <h4>Our Office</h4>
        <p>Address: 101 Travel Street, New Delhi, India</p>
        <p>Phone: +91 98765 43210</p>
        <p>Email: support@travelnow.com</p>
        <hr>
        <h5>Office Time</h5>
        <p>Monday to Friday: 9:00 AM to 6:00 PM</p>
        <p>Saturday: 10:00 AM to 4:00 PM</p>
      </div>
    </div>

  </div>
</div>

<footer>@ 2026 TravelNow</footer>

</body>
</html>     
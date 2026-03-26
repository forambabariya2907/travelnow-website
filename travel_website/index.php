<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">   <!-- IMPORTANT: Fix emoji/text issue -->
  <title>TravelNow</title>

  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="hero">
  <div class="container">
    <h1>Explore the World 🌍</h1>
    <p>Start your dream vacation with us</p>

    <a href="packages.php" class="btn btn-custom">
      View Travel Packages
    </a>

    <button id="offerBtn" class="btn btn-light ml-2">
      Special Offer
    </button>
  </div>
</div>

<script>
$("#offerBtn").click(function(){
  alert("Get 25% discount on all travel packages!");
});
</script>

<footer>
  © 2026 TravelNow. All rights reserved.
</footer>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Travel Packages</title>

  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    .card-img-top {
      height: 180px;
      object-fit: cover;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h2 class="text-center">Travel Packages</h2>
  <p class="text-center">Select your favourite place and book now</p>
  <div class="row mt-4">

<?php

/* Package images */
$packages = array(
  "Paris" => "https://images.unsplash.com/photo-1502602898657-3e91760cbb34",
  "Dubai" => "https://images.unsplash.com/photo-1526495124232-a04e1849168c",
  "India" => "https://images.unsplash.com/photo-1548013146-72479768bada",
  "New York" => "https://images.unsplash.com/photo-1549924231-f129b911e442",
  "Tokyo" => "https://images.unsplash.com/photo-1549692520-acc6669e2f0c",
  "London" => "https://images.unsplash.com/photo-1470770841072-f978cf4d019e",
  "Sydney" => "https://images.unsplash.com/photo-1501594907352-04cda38ebc29",
  "Rome" => "https://images.unsplash.com/photo-1506744038136-46273834b3fb",
  "Bali" => "https://images.unsplash.com/photo-1506744038136-46273834b3fb",
  "Barcelona" => "https://images.unsplash.com/photo-1467269204594-9661b134dd2b",
  "Amsterdam" => "https://images.unsplash.com/photo-1506748686214-e9df14d4d9d0",
  "Singapore" => "https://images.unsplash.com/photo-1549924231-f129b911e442",
  "Cape Town" => "https://images.unsplash.com/photo-1506744038136-46273834b3fb",
  "Istanbul" => "https://images.unsplash.com/photo-1519125323398-675f0ddb6308",
  "Moscow" => "https://images.unsplash.com/photo-1500534623283-312aade485b7",
  
);

foreach ($packages as $place => $img) {
  echo '
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <img src="'.$img.'?auto=format&fit=crop&w=400&q=80"
           class="card-img-top"
           alt="'.htmlspecialchars($place).'">

      <div class="card-body text-center">
        <h5>'.htmlspecialchars($place).'</h5>
        <p>Price starting from ₹30,000 per person</p>
        <a href="booking.php?place='.urlencode($place).'"
           class="btn btn-primary">
           Book Now
        </a>
      </div>
    </div>
  </div>';
}
?>

  </div>
</div>

<footer class="text-center mt-4 p-3 bg-black">
  © 2026 TravelNow. All rights reserved.
</footer>

</body>
</html>

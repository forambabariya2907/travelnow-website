<!DOCTYPE html>
<html>
<head>
  <title>Booking Receipt</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    body {
      background: #f5f5f5;
    }
    .receipt {
      background: white;
      padding: 30px;
      margin: 40px auto;
      max-width: 700px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .receipt h2 {
      border-bottom: 2px dashed #ccc;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<?php
$place    = $_POST['place'];
$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$date     = $_POST['date'];
$persons  = $_POST['persons'];
$package  = $_POST['package'];
$price    = $_POST['price'];
$total    = $_POST['total'];
?>

<div class="receipt">
  <h2 class="text-center">Travel Booking Receipt</h2>

  <table class="table table-bordered">
    <tr>
      <th>Destination</th>
      <td><?php echo $place; ?></td>
    </tr>
    <tr>
      <th>Customer Name</th>
      <td><?php echo $name; ?></td>
    </tr>
    <tr>
      <th>Email Address</th>
      <td><?php echo $email; ?></td>
    </tr>
    <tr>
      <th>Phone Number</th>
      <td><?php echo $phone; ?></td>
    </tr>
    <tr>
      <th>Travel Date</th>
      <td><?php echo $date; ?></td>
    </tr>
    <tr>
      <th>No. of Travelers</th>
      <td><?php echo $persons; ?></td>
    </tr>
    <tr>
      <th>Package Price (Per Person)</th>
      <td><?php echo number_format($price); ?></td>
    </tr>
    <tr>
      <th>Total Amount</th>
      <td><strong><?php echo number_format($total); ?></strong></td>
    </tr>
  </table>

  <div class="text-center mt-4">
    <button onclick="window.print()" class="btn btn-success">
      Print Receipt
    </button>
    <a href="index.php" class="btn btn-secondary ml-2">
      Back to Home
    </a>
  </div>
</div>

</body>
</html>   
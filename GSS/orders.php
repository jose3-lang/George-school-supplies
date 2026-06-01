<?php

@include 'config.php';

// Start the session
session_start();

// Check if user is logged in
$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
}

// Fetch user information including contact_number
$select_user_info = $conn->prepare("SELECT name, email, address, contact_number FROM `users` WHERE id = ?");
$select_user_info->execute([$user_id]);
$user_info = $select_user_info->fetch(PDO::FETCH_ASSOC);

// Fetch placed orders
$select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
$select_orders->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Orders</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="placed-orders">

   <h1 class="title">Placed Orders</h1>

   <div class="box-container">

   <?php
      // Check if there are orders
      if ($select_orders->rowCount() > 0) {
         // Loop through each order
         while ($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)) { 
   ?>
   <div class="box">
      <p> Placed on: <span><?= $fetch_orders['placed_on']; ?></span> </p>
      <p> Name: <span><?= $fetch_orders['user_name']; ?></span> </p>
      <p> Email: <span><?= $fetch_orders['user_email']; ?></span> </p>
      <p> Address: <span><?= $fetch_orders['user_address']; ?></span> </p>
      <p> Contact Number: <span><?= $user_info['contact_number']; ?></span> </p>
      <p> Payment Method: <span><?= $fetch_orders['method']; ?></span> </p>
      <p> Your Orders: <span><?= $fetch_orders['total_products']; ?></span> </p>
      <p> Total Price: <span>₱<?= $fetch_orders['total_price']; ?>/-</span> </p>
      <p> Payment Status: <span style="color: <?php echo ($fetch_orders['payment_status'] == 'pending') ? 'red' : 'green'; ?>"><?= $fetch_orders['payment_status']; ?></span> </p>
   </div>
   <?php
         }
      } else {
         // Display message if no orders are placed
         echo '<p class="empty">No orders placed yet!</p>';
      }
   ?>

   </div>

</section>

<?php include 'footer.php'; ?>

<script src="script.js"></script>

</body>
</html>

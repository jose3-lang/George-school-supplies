<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:login.php');
}

if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_review = $conn->prepare("DELETE FROM `product_reviews` WHERE feedback_id = ?");
   $delete_review->execute([$delete_id]);
   header('location:admin_reviews.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product Reviews</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="messages">

   <h1 class="title">Product Reviews</h1>

   <div class="box-container">

      <?php
      $select_reviews = $conn->prepare("SELECT * FROM `product_reviews`");
      $select_reviews->execute();
      if ($select_reviews->rowCount() > 0) {
         while ($fetch_review = $select_reviews->fetch(PDO::FETCH_ASSOC)) {
      ?>
            <div class="box">
               <p>User ID: <span><?= $fetch_review['user_id']; ?></span></p>
               <p>Product ID: <span><?= $fetch_review['product_id']; ?></span></p>
               <p>Rating: <span><?= $fetch_review['rating']; ?></span></p>
               <p>Review Text: <span><?= $fetch_review['review_text']; ?></span></p>
               <p>Created At: <span><?= $fetch_review['created_at']; ?></span></p>
               <a href="admin_reviews.php?delete=<?= $fetch_review['id']; ?>" class="delete-btn" onclick="return confirm('Delete this review?');">Delete</a>
            </div>
      <?php
         }
      } else {
         echo '<p class="empty">No reviews yet!</p>';
      }
      ?>

   </div>

</section>

<script src="script.js"></script>

</body>
</html>

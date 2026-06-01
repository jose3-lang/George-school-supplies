<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:login.php');
}

if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_users = $conn->prepare("DELETE FROM `users` WHERE id = ?");
   $delete_users->execute([$delete_id]);
   header('location:users.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>users</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="user-accounts">

   <h1 class="title">user accounts</h1>

   <div class="box-container">

      <?php
      // Query to get both user and admin accounts
      $select_accounts = $conn->prepare("SELECT id, name, email, password, user_type, image, address, contact_number FROM `users` WHERE user_type = ? UNION SELECT id, name, email, password, 'admin' AS user_type, image, NULL AS address, NULL AS contact_number FROM `admin`");
      $select_accounts->execute(['user']);

      while ($fetch_accounts = $select_accounts->fetch(PDO::FETCH_ASSOC)) {
         ?>
         <div class="box">
            <img src="uploaded_img/<?= $fetch_accounts['image']; ?>" alt="">
            <p> user/admin id : <span><?= $fetch_accounts['id']; ?></span></p>
            <p> username : <span><?= $fetch_accounts['name']; ?></span></p>
            <p> email : <span><?= $fetch_accounts['email']; ?></span></p>
            <p> user/admin type : <span style="color:<?php if (isset($fetch_accounts['user_type']) && $fetch_accounts['user_type'] == 'user') { echo 'orange'; } elseif (isset($fetch_accounts['admin_type']) && $fetch_accounts['admin_type'] == 'admin') { echo 'blue'; } ?>">
   <?php
   if (isset($fetch_accounts['user_type'])) {
      echo $fetch_accounts['user_type'];
   }
   if (isset($fetch_accounts['admin_type']) && $fetch_accounts['admin_type'] == 'admin') {
      echo ' (admin)';
   }
                  ?>
               </span></p>
            <a href="users.php?delete=<?= $fetch_accounts['id']; ?>" onclick="return confirm('delete this user/admin?');" class="delete-btn">delete</a>
         </div>

      <?php
      }
      ?>

   </div>

</section>

<script src="script.js"></script>

</body>
</html>

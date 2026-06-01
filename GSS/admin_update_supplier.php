<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['update_supplier'])){

   $pid = $_POST['pid'];
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $contact = $_POST['contact'];
   $contact = filter_var($contact, FILTER_SANITIZE_STRING);
   $address = $_POST['address'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   $old_image = $_POST['old_image'];

   $update_supplier = $conn->prepare("UPDATE `supplier` SET name = ?, email = ?, contact = ?, address = ? WHERE id = ?");
   $update_supplier->execute([$name, $email, $contact, $address, $pid]);

   $message[] = 'supplier updated successfully!';

   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{

         $update_image = $conn->prepare("UPDATE `supplier` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $pid]);

         if($update_image){
            move_uploaded_file($image_tmp_name, $image_folder);
            unlink('uploaded_img/'.$old_image);
            $message[] = 'image updated successfully!';
         }
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update supplier</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <!-- custom css file link  -->
   <link rel="stylesheet" href="components.css">


</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="update-profile">

<h1 class="title">update supplier</h1>

   <?php
      $update_id = $_GET['update'];
      $select_supplier = $conn->prepare("SELECT * FROM `supplier` WHERE id = ?");
      $select_supplier->execute([$update_id]);
      if($select_supplier->rowCount() > 0){
         while($fetch_supplier = $select_supplier->fetch(PDO::FETCH_ASSOC)){ 
   ?>
  <form action="" method="POST" enctype="multipart/form-data">
      <img src="uploaded_img/<?= $fetch_supplier['image']; ?>" alt="">
      <div class="flex">
         <div class="inputBox">
         <input type="hidden" name="pid" value="<?= $fetch_supplier['id']; ?>">
            <span>name :</span>
            <input type="text" name="name" value="<?= $fetch_supplier['name']; ?>" placeholder="update name" required class="box">
            <span>email :</span>
            <input type="email" name="email" value="<?= $fetch_supplier['email']; ?>" placeholder="update email" required class="box">
            <span>contact :</span>
            <input type="phone" name="contact" value="<?= $fetch_supplier['contact']; ?>" placeholder="update contact" required class="box">
         </div>
         <div class="inputBox">
         <span>update pic :</span>
            <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box">
            <input type="hidden" name="old_image" value="<?= $fetch_supplier['image']; ?>">
            <span>address :</span>
            <input type="text" name="address" value="<?= $fetch_supplier['address']; ?>" placeholder="update address" required class="box"> 
         </div>
      </div>
      <div class="flex-btn">
         <input type="submit" class="btn" value="update supplier" name="update_supplier">
         <a href="admin_supplier.php" class="option-btn">go back</a>
      </div>
   </form>
   <?php
         }
      }else{
         echo '<p class="empty">no supplier found!</p>';
      }
   ?>

</section>













<script src="script.js"></script>

</body>
</html>
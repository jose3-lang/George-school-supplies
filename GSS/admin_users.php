<?php
@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_users = $conn->prepare("DELETE FROM `admin` WHERE id = ?");
   $delete_users->execute([$delete_id]);
   header('location:admin_users.php');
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

   <h1 class="title">admin accounts</h1>

   <div class="box-container">

      <?php
         $select_admins = $conn->prepare("SELECT * FROM `admin`");
         $select_admins->execute();
         while($fetch_admins = $select_admins->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box" style="<?php if($fetch_admins['id'] == $admin_id){ echo 'display:none'; }; ?>">
         <img src="uploaded_img/<?= $fetch_admins['image']; ?>" alt="">
         <p> admin id : <span><?= $fetch_admins['id']; ?></span></p>
         <p> username : <span><?= $fetch_admins['name']; ?></span></p>
         <p> email : <span><?= $fetch_admins['email']; ?></span></p>
         <p> admin type : <span style=" color:<?php if($fetch_admins['admin_type'] == 'admin'){ echo 'orange'; }; ?>"><?= $fetch_admins['admin_type']; ?></span></p>
         <a href="admin_users.php?delete=<?= $fetch_admins['id']; ?>" onclick="return confirm('delete this admin?');" class="delete-btn">delete</a>
      </div>
      <?php
      }
      ?>
   </div>

</section>

<script src="script.js"></script>

</body>
</html>

<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_feedback = $conn->prepare("DELETE FROM `feedback` WHERE feedback_id = ?");
   $delete_feedback->execute([$delete_id]);
   header('location:admin_feedback.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Feedback</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="messages">

   <h1 class="title">Feedback</h1>

   <div class="box-container">

   <?php
      $select_feedback = $conn->prepare("SELECT * FROM `feedback`");
      $select_feedback->execute();
      if($select_feedback->rowCount() > 0){
         while($fetch_feedback = $select_feedback->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p> user id : <span><?= $fetch_feedback['user_id']; ?></span> </p>
      <p> feedback : <span><?= $fetch_feedback['feedback_text']; ?></span> </p>
      <a href="admin_feedback.php?delete=<?= $fetch_feedback['feedback_id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>


   </div>
   <?php
         }
      }else{
         echo '<p class="empty">No feedback yet!</p>';
      }
   ?>

   </div>

</section>
<script src="script.js">

function confirmDelete() {
      return confirm('Delete this feedback?');
   }
</script>
</body>
</html>

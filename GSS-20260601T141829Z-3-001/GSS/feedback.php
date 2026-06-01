<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['submit_feedback'])){

   $feedback_text = $_POST['feedback_text'];
   $feedback_text = filter_var($feedback_text, FILTER_SANITIZE_STRING);

   $insert_feedback = $conn->prepare("INSERT INTO `feedback`(user_id, feedback_text) VALUES(?, ?)");
   $insert_feedback->execute([$user_id, $feedback_text]);
   $message[] = 'Feedback submitted successfully!';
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
   <link rel="stylesheet" href="style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<section class="contact">

   <h1 class="title">Feedback</h1>

   <div class="box-container">

      <form action="" method="POST" class="box">
      <textarea name="feedback_text" class="box" required placeholder="enter your feedback" cols="30" rows="10"></textarea>
         <input type="submit" value="Submit Feedback" name="submit_feedback" class="btn">
      </form>

   </div>

</section>

<?php include 'footer.php'; ?>

<script src="script.js"></script>

</body>
</html>

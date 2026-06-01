<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<section class="about">

   <div class="row">

      <div class="box">
         <img src="images/about-img-1.png" alt="">
         <h3>why choose us?</h3>
         <p>George School Suplies will help you find the best school supplies that 
            you need in just one click. It is affordable yet it has high quality end
             that you will surely love it. So what are you waiting for? 
             Here at George School Supplies we provide your school supplies needs.</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

      <div class="box">
         <img src="images/about-img-2.png" alt="">
         <h3>what we provide?</h3>
         <p>We provide school supplies that is affordable and easy to get by just one click. 
            Surely this will help you in finding your needs and it is also hassle free for your part.</p>
         <a href="shop.php" class="btn">our shop</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">Our team</h1>

   <div class="box-container">

      <div class="box">
         <img src="uploaded_img/Jemuel _ images.jpg" alt="">
        
         
         <h3>Jemuel R. Larios</h3>
      </div>

      <div class="box">
         <img src="uploaded_img/sep.jpg" alt="">
         

         <h3>Joseph Belugolo</h3>
      </div>

      <div class="box">
         <img src="uploaded_img/jay.jpg" alt="">
         
        
         <h3>Jayson Soronio</h3>
      </div>

      <div class="box">
         <img src="uploaded_img/mic.jpg" alt="">
        
        
         <h3>Micaiah Salvador</h3>
      </div>

      
      </div>

   </div>

</section>









<?php include 'footer.php'; ?>

<script src="script.js"></script>

</body>
</html>
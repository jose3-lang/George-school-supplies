<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>

<header class="header">

   <div class="flex">
  
      <a href="home1.php" class="logo">George<span>schoolsupplies</span></a>

      <nav class="navbar">
         <a href="home1.php">Home</a>
         <a href="about.php">About</a>
         <a href="contact.php">Contact</a>
         <a href="Login.php">Login</a>
      </nav>

      

      
      </div>

   </div>

</header>
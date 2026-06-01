<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['update_profile'])){
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING); 
   $contact_number = filter_var($_POST['contact_number'], FILTER_SANITIZE_STRING);

   // Update profile information
   $update_profile = $conn->prepare("UPDATE `users` SET name = ?, email = ?, address = ?, contact_number = ? WHERE id = ?");
   $update_profile->execute([$name, $email, $address, $contact_number, $user_id]);

  // Handle image upload
$image = $_FILES['image']['name'];
$image_size = $_FILES['image']['size'];
$image_tmp_name = $_FILES['image']['tmp_name'];
$image_folder = 'uploaded_img/' . $image;
$old_image = $_POST['old_image'];

if (!empty($image)) {
    // Check image size
    if ($image_size > 2000000) {
        $message[] = 'Image size is too large!';
    } else {
        // Update image in the database
        $update_image = $conn->prepare("UPDATE `users` SET image = ? WHERE id = ?");
        $update_image->execute([$image, $user_id]);

        // Check if the database update was successful
        if ($update_image) {
            // Move uploaded file to the specified folder
            if (move_uploaded_file($image_tmp_name, $image_folder)) {
                // Delete the old image if the new one is uploaded successfully
                if (file_exists('uploaded_img/' . $old_image)) {
                    unlink('uploaded_img/' . $old_image);
                }
                $message[] = 'Image updated successfully!';
            } else {
                $message[] = 'Error uploading the image.';
            }
        } else {
            $message[] = 'Error updating image in the database.';
        }
    }
} else {
    $message[] = 'No new image selected.';
}


   // Update password
   $old_pass = $_POST['old_pass'];
   $update_pass = md5(filter_var($_POST['update_pass'], FILTER_SANITIZE_STRING));
   $new_pass = md5(filter_var($_POST['new_pass'], FILTER_SANITIZE_STRING));
   $confirm_pass = md5(filter_var($_POST['confirm_pass'], FILTER_SANITIZE_STRING));

   if(!empty($update_pass) && !empty($new_pass) && !empty($confirm_pass)){
      if($update_pass != $old_pass){
         $message[] = 'Old password not matched!';
      }elseif($new_pass != $confirm_pass){
         $message[] = 'Confirm password not matched!';
      }else{
         // Update password in the database
         $update_pass_query = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
         $update_pass_query->execute([$confirm_pass, $user_id]);
         $message[] = 'Password updated successfully!';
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
   <title>Update User Profile</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="components.css">
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="update-profile">
   <h1 class="title">Update Profile</h1>

   <form action="" method="POST" enctype="multipart/form-data">
      <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="">
      <div class="flex">
         <div class="inputBox">
            <span>Username :</span>
            <input type="text" name="name" value="<?= $fetch_profile['name']; ?>" placeholder="Update username" required class="box">
            <span>Email :</span>
            <input type="email" name="email" value="<?= $fetch_profile['email']; ?>" placeholder="Update email" required class="box">
            <span>Address :</span>
            <input type="text" name="address" value="<?= $fetch_profile['address']; ?>" placeholder="Update address" required class="box">
            <span>Contact Number :</span>
            <input type="text" name="contact_number" value="<?= $fetch_profile['contact_number']; ?>" placeholder="Update contact number" required class="box">
            <span>Update profile picture :</span>
            <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box">
            <input type="hidden" name="old_image" value="<?= $fetch_profile['image']; ?>">
         </div>
         <div class="inputBox">
            <input type="hidden" name="old_pass" value="<?= $fetch_profile['password']; ?>">
            <span>Old password :</span>
            <input type="password" name="update_pass" placeholder="Enter previous password" class="box">
            <span>New password :</span>
            <input type="password" name="new_pass" placeholder="Enter new password" class="box">
            <span>Confirm password :</span>
            <input type="password" name="confirm_pass" placeholder="Confirm new password" class="box">
         </div>
      </div>
      <div class="flex-btn">
         <input type="submit" class="btn" value="Update Profile" name="update_profile">
         <a href="home.php" class="option-btn">Go back</a>
      </div>
   </form>
</section>

<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>

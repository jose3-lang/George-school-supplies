<?php
include 'config1.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
    $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
    $user_type = $_POST['user_type'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']); // Added contact number
    $admin_type = ($_POST['user_type'] == 'admin') ? $_POST['admin_type'] : '';

    $target_dir = "uploaded_img/";
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = $target_dir . $image;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($image_folder, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($image_tmp_name);
    if ($check !== false) {
        $message[] = "File is an image - " . $check["mime"] . ".";
        $uploadOk = 1;
    } else {
        $message[] = "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size
    if ($image_size > 500000) {
        $message[] = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        $message[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $message[] = "Sorry, your file was not uploaded.";
        // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($image_tmp_name, $image_folder)) {
            $message[] = "The file " . htmlspecialchars($image) . " has been uploaded.";
        } else {
            $message[] = "Sorry, there was an error uploading your file.";
        }
    }

    if ($user_type == "user") {
        $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

        if (mysqli_num_rows($select_users) > 0) {
            $message[] = 'User already exists!';
        } else {
            if ($pass != $cpass) {
                $message[] = 'Confirm password not matched!';
            } else {
                mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type, address, contact_number, image) VALUES('$name', '$email', '$cpass', '$user_type', '$address', '$contact_number', '$image_folder')") or die('query failed');
                $message[] = 'Registered successfully!';
                header('location: login.php');
            }
        }
    } elseif ($user_type == "admin") {
        $select_admins = mysqli_query($conn, "SELECT * FROM `admin` WHERE email = '$email' AND password = '$pass'") or die('query failed');

        if (mysqli_num_rows($select_admins) > 0) {
            $message[] = 'Admin already exists!';
        } else {
            if ($pass != $cpass) {
                $message[] = 'Confirm password not matched!';
            } else {
                mysqli_query($conn, "INSERT INTO `admin`(name, email, password, admin_type, address, contact_number, image) VALUES('$name', '$email', '$cpass', '$admin_type', '$address', '$contact_number', '$image_folder')") or die('query failed');
                $message[] = 'Registered successfully!';
                header('location: login.php');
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
    <title>Register</title>

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
        <div class="message">
            <span>' . $message . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<div class="form-container">
    <form action="" method="post" enctype="multipart/form-data">
        <h3>Register Now</h3>
        <input type="text" name="name" placeholder="Enter your name" required class="box">
        <input type="email" name="email" placeholder="Enter your email" required class="box">
        <input type="password" name="password" placeholder="Enter your password" required class="box">
        <input type="password" name="cpassword" placeholder="Confirm your password" required class="box">
        <input type="text" name="address" placeholder="Enter your address" required class="box">
        <input type="text" name="contact_number" placeholder="Enter your contact number" required class="box">
        <select name="user_type" class="box">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <input type="file" name="image" accept="image/*" class="box">
        <input type="submit" name="submit" value="Register Now" class="btn">
        <p>Already have an account? <a href="login.php">Login now</a></p>
    </form>
</div>

</body>
</html>

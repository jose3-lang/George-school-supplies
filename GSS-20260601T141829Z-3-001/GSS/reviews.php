<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
}

if (isset($_POST['submit_review'])) {

    $product_id = $_POST['product_id'];
    $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);
    $rating = $_POST['rating'];
    $rating = filter_var($rating, FILTER_SANITIZE_STRING);
    $review_text = $_POST['review_text'];
    $review_text = filter_var($review_text, FILTER_SANITIZE_STRING);

    $insert_review = $conn->prepare("INSERT INTO `product_reviews` (user_id, product_id, rating, review_text) VALUES (?, ?, ?, ?)");
    $insert_review->execute([$user_id, $product_id, $rating, $review_text]);
    $message[] = 'Review submitted successfully!';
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
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="products">
    <div class="box-container">
        <?php
        $select_products = $conn->prepare("SELECT * FROM `products`");
        $select_products->execute();
        if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
        ?>

                <form action="" class="box" method="POST">
                    <div class="price">₱<span><?= $fetch_products['price']; ?></span>/-</div>
                    <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
                    <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
                    <div class="name"><?= $fetch_products['name']; ?></div>
                    <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">
                   
                </form>

        <?php
            }
        } else {
            echo '<p class="empty">No products found!</p>';
        }
        ?>
    </div>
</section>

<section class="contact">
    <div class="box-container">
        <form action="" method="POST" class="box">
            <div class="box-container">
                <h1>Your Rating:</h1>
                <select name="rating" class="box" required>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="box-container">
            <h1>Your Review:</h1>
                <textarea name="review_text" class="box" required placeholder="Write your review" cols="30" rows="10"></textarea>
            </div>
            <input type="submit" value="Submit Review" name="submit_review" class="btn">
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>


 

    <script src="script.js"></script>

</body>

</html>

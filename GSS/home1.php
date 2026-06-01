

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home page</title>
   <style>
      
      .home1-bg {
    background: url('bg1.jpg') no-repeat;
    background-size: cover;
    background-position: center;
}

.home1-bg .home .slide-container {
    margin-top: 12rem;
}

.home1-bg .home .slide-container .slide {
    display: none;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.home1-bg .home .slide-container .slide.active {
    display: flex;
}

.home1-bg .home .slide-container .slide .image {
    flex: 1 1 40rem;
    animation: fadeRight .4s linear;
}

.home1-bg .home .slide-container .slide .image img {
    width: 70%;
    height: 100%
}

.home1-bg .home .slide-container .slide .content {
    flex: 1 1 40rem;
    text-align: center;
    animation: fadeLeft .4s linear;
}

.home1-bg .home .slide-container .slide .content h3 {
    color: var(--white);
    margin-bottom: 3rem;
    text-transform: capitalize;
    font-size: 7.5rem;
    text-shadow: var(--box-shadow);
    line-height: 1;
}

.home1-bg .home .slide-container .slide .content .fa-angle-left,
.home1-bg .home .slide-container .slide .content .fa-angle-right {
    height: 5rem;
    width: 5rem;
    line-height: 4.8rem;
    font-size: 2rem;
    color: var(--black);
    background-color: var(--white);
    margin: 0 .5rem;
    box-shadow: var(--box-shadow);
    cursor: pointer;
    border-radius: .5rem;
}

.home1-bg .home .slide-container .slide .content .fa-angle-left:hover,
.home1-bg .home .slide-container .slide .content .fa-angle-right:hover {
    background-color: var(--red);
    color: var(--white);
}


  </style>
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style.css">

</head>
<body>
   
<?php include 'header1.php'; ?>

<div class="home-bg">

   <section class="home">

      <div class="content">
         <span>Hey there! Welcome to</span>
         <h3> George School Supplies</h3>
         <p style="color :green;" >  your ultimate source for quality, affordable school and office essentials.
             Elevate your space with our cool and practical products. Simplify your life with George!</p>
         <a href="about.php" class="btn">about us</a>
      </div>

   </section>

</div>
<div class="home1-bg">

   <section class="home" id="home">

      <div class="slide-container">

         <div class="slide active">
            <div class="image">
               <img src="penss.jpg" alt="">
            </div>
            <div class="content">
               <h3>Pencil</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>

         <div class="slide">
            <div class="image">
               <img src="notes.jpg" alt="">
            </div>
            <div class="content">
               <h3>Notebook</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>

         <div class="slide">
            <div class="image">
               <img src="Binder.jpg" alt="">
            </div>
            <div class="content">
               <h3>Binder</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>

         <div class="slide">
            <div class="image">
               <img src="Art Supplies.jpg" alt="">
            </div>
            <div class="content">
               <h3>Art Supplies</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>

         <div class="slide">
            <div class="image">
               <img src="calcs.jpg" alt="">
            </div>
            <div class="content">
               <h3>Electronics</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>

         <div class="slide">
            <div class="image">
               <img src="folds.jpg" alt="">
            </div>
            <div class="content">
               <h3>Storage</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>
         <div class="slide">
            <div class="image">
               <img src="Desk.jpg" alt="">
            </div>
            <div class="content">
               <h3>Desk Accessories</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>
         <div class="slide">
            <div class="image">
               <img src="Bag.jpg" alt="">
            </div>
            <div class="content">
               <h3>Back Packs</h3>
               <div class="fas fa-angle-left" onclick="prev()"></div>
               <div class="fas fa-angle-right" onclick="next()"></div>
            </div>
         </div>
      </div>

   </section>
<section class="home-category">

   <h1 class="title" style="color: Black;">Welcome to George School supplies</h1>

   <div class="box-container">

      <div class="box">
         <img src="penss.jpg" alt="">
         <h3>writing tools</h3>
         <a href="" class="btn">Writing Tools</a>
      </div>

      <div class="box">
         <img src="notes.jpg" alt="">
         <h3>notebooks</h3>
         <a href="" class="btn">Notebooks</a>
      </div>

      <div class="box">
         <img src="Binder.jpg" alt="">
         <h3>binders</h3>
         <a href="" class="btn">Binders</a>
      </div>

      <div class="box">
         <img src="Art Supplies.jpg" alt="">
         <h3>arts supplies</h3>
         <a href="" class="btn">Art supplies</a>
      </div>
      <div class="box">
         <img src="calcs.jpg" alt="">
         <h3>electronics</h3>
         <a href="" class="btn">Electronics</a>
      </div>
      <div class="box">
         <img src="folds.jpg" alt="">
         <h3>Storage</h3>
         <a href="" class="btn">Storage</a>
      </div>
      <div class="box">
         <img src="Desk.jpg" alt="">
         <h3>Desk Accessories</h3>
         <a href="" class="btn">Desk Accessories</a>
      </div>
      <div class="box">
         <img src="Bag.jpg" alt="">
         <h3>back packs</h3>
         <a href="" class="btn">Backpacks</a>
      
   </div>

</section>


 <script>
        // Your JavaScript code goes here
        let slides = document.querySelectorAll('.home1-bg .home .slide-container .slide');
        let index = 0;

        function next(){
            slides[index].classList.remove('active');
            index = (index + 1) % slides.length;
            slides[index].classList.add('active');
        }

        function prev(){
            slides[index].classList.remove('active');
            index = (index - 1 + slides.length) % slides.length;
            slides[index].classList.add('active');
        }
        
    </script>






<?php include 'footer.php'; ?>

<script src="script.js"></script>

</body>
</html>
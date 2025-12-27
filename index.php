<?php
session_start();

require_once './API/config.php';

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_id']);

// Check if the popup should be shown (first visit and not logged in)
$show_popup = !$is_logged_in && !isset($_SESSION['popup_shown']);


// Set a cookie to prevent the popup from showing again
if ($show_popup) {
  $_SESSION['popup_shown'] = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Fusion</title>
    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

    <link rel="stylesheet" href="./Style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />
    <?php include './Script/script_link.php';?>
</head>
<body>
<!-- NavBar -->
<?php include 'Components/NavBar.php'; ?>

  <!--PopUp  -->
  <!-- Show popup if not logged in -->
    <?php include 'Components/PopUp.php'; ?>

    <!-- Hero Section -->
    <section class="relative w-full h-[500px] bg-cover bg-center flex items-center hero-section-container" >
  <div class="m-auto max-w-xl text-center">
    <h1 class="text-4xl md:text-5xl font-bold text-white drop-shadow-lg mb-4 text-shadow-md text-shadow-black">Welcome to Food Fusion</h1>
    <p class="text-base md:text-lg text-white drop-shadow-md mb-6 text-shadow-md text-shadow-black">
      Discover delightful recipes, culinary inspiration, and a vibrant food-loving community all in one place.
    
    </p>
    <a href="#" class=" relative z-30 inline-block px-6 py-3 bg-teal-500 text-white font-semibold rounded-xl shadow hover:bg-teal-600 transition duration-300">
      Explore Recipes
    </a>
  </div>
</section>

<!-- Carousel -->
<?php include 'Components/Carousel.php'; ?>


<!-- Mission -->
<section class=" bg-cover bg-center py-16 bg-gray-100 text-gray-900 mission-section">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <h2 class="text-3xl md:text-4xl font-bold mb-4">
      Our Mission
    </h2>
    <div class="w-20 h-1 bg-yellow-300 mx-auto mb-6"></div>
    <p class="text-base md:text-lg leading-relaxed text-gray-700">
    At FoodFusion, we believe that great food starts at home. Our mission is to make cooking a joyful, rewarding experience by providing you with a rich collection of easy-to-follow recipes, expert culinary tips, and inspiration from food lovers around the world.    </p>
  </div>
</section>
<!-- NewFeed -->
<?php include 'Components/NewFeed.php'; ?>

<!-- Cookie -->
<?php include 'Components/Cookie.php'; ?>

<!-- Footer -->
<?php include 'Components/Footer.php';?>
<script src="Script/script.js"></script>
</body>
</html>
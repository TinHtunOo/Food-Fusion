<?php
session_start(); 
require_once '../API/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us | Food Fusion</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />
  <link rel="stylesheet" href="../Style/style.css">  
  <?php include '../Script/script_link.php';?>
</head>
<body class="bg-gray-50 text-gray-900">

  <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>

  <!-- Page Header -->
  <section class="about-us-header--bg bg-cover bg-center text-white py-16 text-center">
    <h1 class="text-4xl font-bold">About Food Fusion</h1>
    <p class="mt-2 text-lg">Bringing the world together one recipe at a time</p>
  </section>

  <!-- About Section -->
  <section class="max-w-6xl mx-auto py-12 px-6">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <div>
        <h2 class="text-3xl font-semibold mb-4">Who We Are</h2>
        <p class="text-gray-700 mb-4">
          Food Fusion is a passionate community of food lovers and creators. Our mission is to make cooking fun, educational, and accessible to everyone.
        </p>
        <p class="text-gray-700">
          Whether you're a professional chef or just love experimenting in the kitchen, we provide the recipes, resources, and inspiration to elevate your cooking experience.
        </p>
      </div>
      <img src="../Resources/Images/about us/meet_team.jpg" alt="Food Fusion Team" class="rounded-xl shadow-md object-cover w-full h-64 md:h-auto">
    </div>
  </section>

  <!-- Our Team Section -->
  <section class="about-us-team--bg text-white bg-cover bg-center  py-12 px-6">
    <div class="max-w-6xl mx-auto text-center">
      <h2 class="text-3xl  font-semibold mb-8">Meet Our Team</h2>
      <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
        <div>
          <img src="../Resources/Images/about us/member_1.jpg" alt="Team member" class="w-32 h-32 mx-auto rounded-full object-cover shadow">
          <h3 class="mt-4 font-bold text-xl">Sara Malik</h3>
          <p class="text-white-600">Founder & Recipe Curator</p>
        </div>
        <div>
          <img src="../Resources/Images/about us/member_2.jpg" alt="Team member" class="w-32 h-32 mx-auto rounded-full object-cover shadow">
          <h3 class="mt-4 font-bold text-xl">Adeel Khan</h3>
          <p class="text-white-600">Community Manager</p>
        </div>
        <div>
          <img src="../Resources/Images/about us/member_3.jpg" alt="Team member" class="w-32 h-32 mx-auto rounded-full object-cover shadow">
          <h3 class="mt-4 font-bold text-xl">Lina Yousaf</h3>
          <p class="text-white-600">Content Lead</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

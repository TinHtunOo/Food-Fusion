<?php
session_start();
require_once '../API/config.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Recipe Collection | Food Fusion</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />

  <link rel="stylesheet" href="../Style/style.css">  
  <?php include '../Script/script_link.php';?>
</head>
<body class="recipe_collection--bg bg-cover bg-center text-gray-900">
    <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <!-- SearchFilterForm -->
   <?php include '../Components/SearchFilterForm.php'; ?>
  <div class=" max-w-7xl mx-auto px-4 py-10">
      <h1 class="text-3xl font-bold mb-6">Recipe Collection</h1>
    <div id="recipeContainer" class="min-h-[100px] grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      
    </div>
  </div>
  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

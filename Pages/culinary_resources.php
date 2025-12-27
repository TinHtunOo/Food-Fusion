<?php
session_start();
require_once '../API/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Culinary Resources | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />
  
</head>
<body class="bg-gray-100 text-gray-900">
  <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <!-- Page Header -->
  <section class="culinary-header--bg bg-cover bg-center text-white py-16 text-center text-shadow-md text-shadow-black">
    <h1 class="text-4xl font-bold">Culinary Resources</h1>
    <p class="mt-2 text-lg">Download free resources to elevate your cooking — recipe cards, technique tutorials, and kitchen hacks.</p>
  </section>
  <div class="min-h-full bg-white max-w-full py-10 px-4">

    <div class=" grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- Resource 1 -->
      

      <div class="bg-white rounded-2xl shadow-xl/30 overflow-hidden">
        <img src="../Resources/Images/culinary-resources/resources_1.jpg" alt="Italian Recipes" class="w-full h-48 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold mb-2">Classic Italian Recipes</h2>
          <p class="mb-4 text-sm text-gray-600">Recipe card for pasta, risotto, and more.</p>
          <a href="../Resources/Downloads/italian_recipes.jpg" download
             class="inline-block bg-yellow-300 hover:bg-yellow-400 text-gray-900 font-medium py-2 px-4 rounded">
            Download Card
          </a>
        </div>
      </div>

      <!-- Resource 2 -->
      <div class="bg-white rounded-2xl shadow-xl/30 overflow-hidden">
        <img src="../Resources/Images/culinary-resources/resources_2.jpg" alt="Knife Skills" class="w-full h-48 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold mb-2">Knife Skills Tutorial</h2>
          <p class="mb-4 text-sm text-gray-600">Step-by-step slicing and dicing guide.</p>
          <a href="../Resources/Downloads/knife_skills.jpg" download
             class="inline-block bg-yellow-300 hover:bg-yellow-400 text-gray-900 font-medium py-2 px-4 rounded">
            Download Guide
          </a>
        </div>
      </div>

      <!-- Resource 3 -->
      <div class="bg-white rounded-2xl shadow-xl/30 overflow-hidden">
        <img src="../Resources/Images/culinary-resources/resources_3.jpg" alt="Kitchen Hacks Video" class="w-full h-48 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold mb-2">Kitchen Hacks Video</h2>
          <p class="mb-4 text-sm text-gray-600">Watch tips that make prep easier.</p>
          <a href="../Resources/Downloads/kitchen_hacks.mp4" download
             class="inline-block bg-yellow-300 hover:bg-yellow-400 text-gray-900 font-medium py-2 px-4 rounded">
            Download Video
          </a>
        </div>
      </div>

    </div>
  </div>
<!-- Footer -->
<?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</body>
</html>

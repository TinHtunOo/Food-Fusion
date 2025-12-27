<?php
session_start();
require_once '../API/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Educational Resources | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />
  
</head>
<body class="bg-gray-100 text-gray-900">
  <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <!-- Page Header -->
  <section class="educational-header--bg bg-cover bg-center text-white py-16 text-center text-shadow-md text-shadow-black">
    <h1 class="text-4xl font-bold">Educational Resources</h1>
    <p class="mt-2 text-lg">Explore food-related environmental topics, from renewable energy in kitchens to sustainable practices in food production.</p>
  </section>
  <div class="min-h-full bg-white max-w-full py-10 px-4">

    <div class=" grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- Resource 1 -->
      <div class="bg-white rounded-2xl shadow-xl/30 overflow-hidden">
        <img src="../Resources/Images/educational-resources/resources_1.jpg" alt="Renewable Energy in Kitchens" class="w-full h-48 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold mb-2">Renewable Energy in the Kitchen</h2>
          <p class="mb-4 text-sm text-gray-600">Infographic on how home kitchens can adopt renewable energy technologies like induction cooking and solar-powered appliances.</p>
          <a href="../Resources/Downloads/renewable_energy.jpg" download
             class="inline-block bg-yellow-300 hover:bg-yellow-400 text-gray-900 font-medium py-2 px-4 rounded">
            Download Photo
          </a>
        </div>
      </div>

      <!-- Resource 2 -->
      <div class="bg-white rounded-2xl shadow-xl/30 overflow-hidden">
        <img src="../Resources/Images/educational-resources/resources_2.jpg" alt="Sustainable Food Systems" class="w-full h-48 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold mb-2">Sustainable Food Systems</h2>
          <p class="mb-4 text-sm text-gray-600">A guide on reducing food waste, choosing sustainable ingredients, and supporting local farms.</p>
          <a href="../Resources/Downloads/foodsystem.jpg" download
             class="inline-block bg-yellow-300 hover:bg-yellow-400 text-gray-900 font-medium py-2 px-4 rounded">
            Download Guide
          </a>
        </div>
      </div>

      <!-- Resource 3 -->
      <div class="bg-white rounded-2xl shadow-xl/30 overflow-hidden">
        <img src="../Resources/Images/educational-resources/resources_3.jpg" alt="Eco-Friendly Cooking Video" class="w-full h-48 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold mb-2">Eco-Friendly Cooking Tips (Video)</h2>
          <p class="mb-4 text-sm text-gray-600">Learn practical tips for saving energy and reducing waste in your everyday cooking routine.</p>
          <a href="../Resources/Downloads/ecofriendly_cooking.mp4" download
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

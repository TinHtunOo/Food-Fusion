<?php
session_start();
require_once '../API/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />
  
</head>
<body class="bg-cover bg-center text-gray-900 contact_us_bg">
     <!-- Navbar -->
<?php include '../Components/Navbar.php'; ?>

<div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

    <!-- Left Side: Hidden on small screens -->
    <div class="relative md:block hidden">
      <div class="absolute inset-0   flex items-center justify-center p-5">
        <div class="text-white bg-gray-900/40 rounded-xl max-w-md p-10 text-shadow-md text-shadow-black">
          <h2 class="text-3xl font-bold mb-4">Get In Touch with FoodFusion</h2>
          <p class="text-lg leading-relaxed">Have questions, suggestions, or just want to say hello? We’d love to hear from you! Fill out the form and we'll get back to you shortly.</p>
        </div>
      </div>
    </div>

    <!-- Right Side: Full-width form -->
    <div class="flex items-center justify-center p-6 sm:p-10  w-full">
      <div class=" bg-white p-8 rounded-xl  w-full">

        <!-- Success Alert -->
        <?php if (isset($_GET['success']) && $_GET['success'] === 'true'): ?>
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            Message sent successfully!
          </div>
        <?php endif; ?>

        <h3 class="text-2xl font-semibold mb-6">Contact Us</h3>

        <form action="../API/contact_process.php" method="POST" class="space-y-4 w-full">
          <div>
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" required class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-500">
          </div>
          <div>
            <label class="block mb-1 font-medium">Email</label>
            <input type="email" name="email" required class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-500">
          </div>
          <div>
            <label class="block mb-1 font-medium">Subject</label>
            <input type="text" name="subject" required class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-500">
          </div>
          <div>
            <label class="block mb-1 font-medium">Message</label>
            <textarea name="message" rows="5" required
              class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
          </div>
          <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-2 rounded w-full sm:w-auto">
            Send Message
          </button>
        </form>

      </div>
    </div>
  </div>
    
    
<!-- Footer -->
<?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

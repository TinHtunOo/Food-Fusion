<?php
session_start(); 
require_once '../API/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Help Center | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />

</head>
<body class="bg-gray-50 text-gray-800 ">
    <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-4">Help Center</h1>
    <p class="mb-6">
      Welcome to the <strong>Food Fusion Help Center</strong>! Find answers to your questions and guidance on using our platform.
    </p>

    <h2 class="text-xl font-semibold mb-2">1. Getting Started</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>Creating an Account:</strong> Sign up with your email and start sharing recipes.</li>
      <li><strong>Updating Your Profile:</strong> Edit your username, bio, or preferences anytime.</li>
      <li><strong>Recipe Submission:</strong> Easily upload and share your favorite dishes with the community.</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">2. Recipe Collection & Sharing</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>How to Save Recipes:</strong> Bookmark your favorite recipes for easy access.</li>
      <li><strong>Sharing Recipes:</strong> Post your creations and engage with other food lovers.</li>
      <li><strong>Editing or Deleting Recipes:</strong> Manage your submissions through your profile settings.</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">3. Community Guidelines & Moderation</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>Respect & Etiquette:</strong> Follow our Community Guidelines for a positive experience.</li>
      <li><strong>Reporting Issues:</strong> Use the report function to flag inappropriate content.</li>
      <li><strong>Account Suspension & Appeals:</strong> Contact support if your account is restricted.</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">4. Privacy & Security</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>Managing Personal Data:</strong> Control what information is visible on your profile.</li>
      <li><strong>Privacy Policy Overview:</strong> Learn how we protect your data <a href="privacy_policy.php" class="text-teal-600 underline">here</a>.</li>
      <li><strong>Blocking & Reporting Users:</strong> Maintain a safe environment by managing interactions.</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">5. Technical Support</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>Troubleshooting Website Issues:</strong> Clear cache, update browser, or try another device.</li>
      <li><strong>App & Mobile Accessibility:</strong> Ensure compatibility with your device.</li>
      <li><strong>Contacting Support:</strong> Reach out via <a href="foodfusion1999@gmail.com" class="text-teal-600 underline">foodfusion1999@gmail.com</a> for further assistance.</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">6. Frequently Asked Questions (FAQs)</h2>
    <p class="mb-6">
      Browse common questions and quick solutions. Can’t find an answer? <a href="foodfusion1999@gmail.com" class="text-teal-600 underline">Contact us</a> for personalized help!
    </p>
  </div>
  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

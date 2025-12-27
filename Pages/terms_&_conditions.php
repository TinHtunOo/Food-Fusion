<?php
session_start(); 
require_once '../API/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Terms and Conditions | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />

</head>
<body class="bg-gray-50 text-gray-800 ">
  <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-4xl font-bold mb-2">Terms and Conditions</h1>
    <p class="text-sm text-gray-600 mb-6">Effective Date: <strong>May 20 2025</strong></p>

    <h2 class="text-xl font-semibold mt-6 mb-2">1. Introduction</h2>
    <p class="mb-4">
      Welcome to <strong>Food Fusion!</strong> By using our website, sharing recipes, and engaging with our content,
      you agree to the following terms and conditions. Please read them carefully.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">2. User Accounts</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>You must provide accurate information when creating an account.</li>
      <li>You are responsible for maintaining the confidentiality of your login details.</li>
      <li>We reserve the right to suspend or terminate accounts that violate our policies.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">3. Recipe Submissions & Content Ownership</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>You retain ownership of recipes you submit. However, by sharing them, you grant Food Fusion a non-exclusive license to display and distribute them on our platform.</li>
      <li>Submitted recipes must not contain copyrighted or plagiarized content.</li>
      <li>We may remove inappropriate or harmful content at our discretion.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">4. Use of Website & Restrictions</h2>
    <p class="mb-4">You agree NOT to:</p>
    <ul class="list-disc pl-6 mb-4">
      <li>Misuse the platform for illegal or unethical purposes.</li>
      <li>Post offensive, defamatory, or misleading content.</li>
      <li>Attempt to disrupt or harm the website's functionality.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">5. Privacy & Data Usage</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Your personal data will be handled as outlined in our <a href="privacy_policy.php" class="text-teal-600 underline">Privacy Policy</a>.</li>
      <li>We use cookies to enhance your experience—review our cookie settings for more details.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">6. Third-Party Links</h2>
    <p class="mb-4">
      Our site may contain links to third-party websites. We are not responsible for their content or policies, so proceed at your own discretion.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">7. Limitation of Liability</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>We strive for accuracy, but we do not guarantee recipe outcomes or nutritional details.</li>
      <li>Food Fusion shall not be liable for any direct or indirect damages resulting from the use of our website or recipes.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">8. Modifications to Terms</h2>
    <p class="mb-4">
      We may update these terms periodically. Continued use of Food Fusion after changes signifies acceptance of the updated terms.
    </p>

  </div>
  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

<?php
session_start(); 
require_once '../API/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Community Guidelines | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />

</head>
<body class="bg-gray-50 text-gray-800 ">
    <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-4xl font-bold mb-2">Community Guidelines</h1>
    <p class="text-sm text-gray-600 mb-6">Effective Date: <strong>May 20 2025</strong></p>

    <p class="mb-4">
      Welcome to <strong>Food Fusion</strong>, a community where food lovers share their passion for cooking and creativity! To foster a welcoming and respectful environment, please adhere to the following guidelines:
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">1. Respect & Kindness</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Treat all members with courtesy and respect.</li>
      <li>Avoid hate speech, discrimination, or personal attacks.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">2. Content Quality</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Share original or properly credited recipes.</li>
      <li>Provide accurate and clear instructions to help others.</li>
      <li>No spam, misleading information, or irrelevant promotions.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">3. Appropriate Communication</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Keep discussions constructive and on-topic.</li>
      <li>Avoid offensive language, profanity, or inappropriate content.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">4. No Plagiarism or Copyright Violations</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Only share content that you own or have permission to use.</li>
      <li>Do not copy recipes or images from other sites without proper attribution.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">5. Safety & Privacy</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Do not share personal information publicly.</li>
      <li>Report suspicious or harmful activity to moderators.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">6. Moderation & Rule Enforcement</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Our team monitors content to ensure a safe and respectful space.</li>
      <li>Violations may result in content removal, warnings, or account suspension.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">7. Feedback & Improvement</h2>
    <p class="mb-6">
      We welcome suggestions to enhance our platform—feel free to reach out!
    </p>

    <p class="font-medium">
      By participating in Food Fusion, you agree to uphold these community guidelines. Let’s create an inspiring space for food lovers together!
    </p>
  </div>
  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

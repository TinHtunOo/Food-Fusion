<?php
session_start(); 
require_once '../API/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Privacy Policy | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />

</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-4xl font-bold mb-2">Privacy Policy</h1>
    <p class="text-sm text-gray-600 mb-6">Effective Date: <strong>May 20 2025</strong></p>

    <h2 class="text-xl font-semibold mt-6 mb-2">1. Introduction</h2>
    <p class="mb-4">
      Welcome to <strong>Food Fusion!</strong> Your privacy is important to us, and we are committed to protecting your personal data.
      This policy explains how we collect, use, and safeguard your information when you share recipes, browse collections, or interact with our website.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">2. Information We Collect</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>Personal Information:</strong> Name, email address, and any other details you provide when creating an account or submitting recipes.</li>
      <li><strong>Usage Data:</strong> Browsing history, interactions with recipe collections, and preferences to improve your experience.</li>
      <li><strong>Cookies:</strong> Small data files that help us remember user preferences and optimize website performance.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">3. How We Use Your Information</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Facilitate recipe sharing and interaction with collections.</li>
      <li>Provide personalized recommendations and improve website functionality.</li>
      <li>Communicate updates, promotions, and relevant content (if opted-in).</li>
      <li>Ensure security and prevent fraud.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">4. Sharing Your Information</h2>
    <p class="mb-4">
      We do not sell or trade personal data. However, your shared recipes and public interactions may be visible to other users.
      We may disclose your data when legally required or to safeguard our platform.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">5. Data Security</h2>
    <p class="mb-4">
      We implement robust security measures to protect your information from unauthorized access, alteration, or loss.
      However, no system is entirely foolproof, so we encourage safe internet practices.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">6. Your Choices & Rights</h2>
    <ul class="list-disc pl-6 mb-4">
      <li>Update or delete your profile information.</li>
      <li>Opt-out of marketing emails.</li>
      <li>Request access to the personal data we hold about you.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">7. Third-Party Links</h2>
    <p class="mb-4">
      Our website may contain links to third-party sites. We are not responsible for their privacy practices,
      so we encourage users to review external policies before sharing information.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">8. Updates to This Policy</h2>
    <p class="mb-4">
      We may update this policy periodically. Significant changes will be communicated via email or website notifications.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">9. Contact Us</h2>
    <p class="mb-10">
      For any privacy concerns or inquiries, please contact us at <a href="mailto:[Your Email]" class="text-teal-600 underline">foodfusion1999@gmail.com</a>.
    </p>
  </div>
  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>

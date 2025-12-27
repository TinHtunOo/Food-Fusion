
<?php
session_start();
require_once '../API/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cookie Policy | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>
<body class="bg-gray-50 text-gray-800">
  <!-- Navbar -->
  <?php include '../Components/Navbar.php'; ?>
  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-4xl font-bold mb-2">Cookie Policy</h1>
    <p class="text-sm text-gray-600 mb-6">Effective Date: <strong>May 20, 2025</strong></p>

    <h2 class="text-xl font-semibold mt-6 mb-2">1. What Are Cookies?</h2>
    <p class="mb-4">
      Cookies are small text files stored on your device by your web browser. They help websites remember your preferences, login status, and enhance your browsing experience.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">2. How We Use Cookies</h2>
    <ul class="list-disc pl-6 mb-4">
      <li><strong>Essential Cookies:</strong> Required for basic website functionality, such as logging in and navigating pages.</li>
      <li><strong>Performance Cookies:</strong> Help us analyze site usage and improve performance.</li>
      <li><strong>Preference Cookies:</strong> Remember your settings and preferences for a personalized experience.</li>
      <li><strong>Third-Party Cookies:</strong> May be set by external services (e.g., analytics, social media) integrated into our site.</li>
    </ul>

    <h2 class="text-xl font-semibold mt-6 mb-2">3. Managing Your Cookie Preferences</h2>
    <p class="mb-4">
      You can control and delete cookies through your browser settings. Please note that disabling certain cookies may affect your experience on our website.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">4. Changes to This Cookie Policy</h2>
    <p class="mb-4">
      We may update this Cookie Policy from time to time. Any changes will be posted on this page with an updated effective date.
    </p>

    <h2 class="text-xl font-semibold mt-6 mb-2">5. Contact Us</h2>
    <p class="mb-10">
      If you have any questions about our use of cookies, please contact us at <a href="mailto:foodfusion1999@gmail.com" class="text-teal-600 underline">foodfusion1999@gmail.com</a>.
    </p>
  </div>
  <!-- Footer -->
  <?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>
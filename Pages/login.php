<?php
session_start();
$isLocked = isset($_SESSION['locked_until']) && time() < $_SESSION['locked_until'];
$remainingTime = $isLocked ? $_SESSION['locked_until'] - time() : 0;

if (!$isLocked && isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 3) {
  unset($_SESSION['login_attempts'], $_SESSION['locked_until']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css" />
</head>
<body class="login--bg relative  bg-cover bg-center flex items-center justify-center min-h-screen px-4">

  <div class="bg-white z-30 p-8 rounded-xl shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-900">Login to Food Fusion</h2>

    <!-- Show Timer after three failed attempts -->
    <?php if ($isLocked): ?>
      <p id="countdown" class="text-red-600 mb-4 font-semibold"></p>
    <?php endif; ?>

    <!-- Show success message after registration -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="mb-4 text-green-600 font-medium bg-green-100 p-2 rounded">
        <?= $_SESSION['success'];
        unset($_SESSION['success']); ?>
      </div>
    <?php endif; ?>

    <!-- Show login error -->
    <?php if (isset($_SESSION['login_error'])): ?>
      <div class="mb-4 text-red-600 font-medium bg-red-100 p-2 rounded">
        <?= $_SESSION['login_error'];
        
        unset($_SESSION['login_error']); ?>
      </div>
    <?php endif; ?>

   

    <form action="../api/login_user.php" method="POST" class="space-y-4">
      <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '../index.php') ?>">
      <div>
        <label class="block text-gray-700 font-medium mb-1" for="email">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
      </div>
      <div>
        <label class="block text-gray-700 font-medium mb-1" for="password">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
      </div>
      <button id="loginBtn" type="submit" class="w-full disabled:bg-gray-200 disabled:cursor-not-allowed cursor-pointer bg-teal-500 enabled:hover:bg-teal-600 text-white py-2 rounded-md transition">
        Login
      </button>
    </form>

    <p class="mt-4 text-sm text-center text-gray-600">
      Don't have an account? <a href="register.php" class="text-teal-500 hover:underline">Register here</a>
    </p>
  </div>


  <script>
    let lockDuration = <?= $remainingTime ?>;
    window.onload = () => {
      const countdown = document.getElementById("countdown");
      const loginBtn = document.getElementById("loginBtn");

      if (lockDuration > 0) {
        loginBtn.disabled = true;
        const interval = setInterval(() => {
          lockDuration--;
          const minutes = Math.floor(lockDuration / 60);
          const seconds = lockDuration % 60;
          countdown.innerText = `You can try again in ${minutes}:${seconds.toString().padStart(2, '0')}`;
          
          if (lockDuration <= 0) {
            clearInterval(interval);
            countdown.innerText = "";
            loginBtn.disabled = false;
          }
        }, 1000);
      }
    };
  </script>
</body>
</html>


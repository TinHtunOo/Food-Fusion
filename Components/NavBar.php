<?php

$nav_link_class = 'text-gray-900 tracking-wide hover:text-teal-500 text-base transition-all duration-300 transform hover:scale-110';
$nav_link_mobile = "block relative pl-4 group hover:text-teal-500";
$vertical_line = "absolute left-0 top-1/2 -translate-y-1/2 h-5 w-0.5 bg-teal-500 opacity-0 transition-all duration-300 group-hover:opacity-100";

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_name']); 
$user_name = $is_logged_in ? $_SESSION['user_name'] : null; 
$profile_initial = $is_logged_in ? strtoupper($user_name[0]) : null; 

?>

<nav class="bg-white relative top-0 z-50 shadow-sm">
  <!-- First Row -->
  <div class="hidden md:flex justify-between items-center lg:px-[100px] md:px-[50px] px-8 py-4 border-b border-gray-200 text-sm text-gray-900">
    <div class="flex space-x-8">
      <a href="<?= BASE_URL ?>" class="<?=$nav_link_class?>">Home</a>
      <a href="<?= BASE_URL ?>Pages/recipe_collection.php" class="<?=$nav_link_class?>">Recipe Collection</a>
      <a href="<?= BASE_URL ?>Pages/about-us.php" class="<?=$nav_link_class?>">About Us</a>
      <a href="<?= BASE_URL ?>Pages/contact_us.php" class="<?=$nav_link_class?>">Contact Us</a>
    </div>
    <div>
      <?php if ($is_logged_in): ?>
        <div class="relative group flex items-center space-x-2">
  <!-- Profile Circle -->
  <div class="w-8 h-8 text-base rounded-full bg-teal-600 text-white flex items-center justify-center font-bold uppercase">
    <?php echo $profile_initial; ?>
  </div>

  <!-- Arrow Icon -->
  <button id="dropdownToggle" class="focus:outline-none cursor-pointer w-8 h-8 rounded-full flex items-center justify-center hover:bg-gray-100 hover:text-teal-900 transition-all duration-300">
    <i class="fas fa-chevron-down text-teal-600 hover:text-teal-900 transition-all duration-300 " ></i>
  </button>

  <!-- Dropdown Menu -->
  <div id="userDropdown"
    class=" absolute top-12 left-0 w-40 bg-white shadow-md rounded-md opacity-0 invisible  transition-all duration-300 z-50">
    
    <span class="block px-4 py-2 bg-gray-200  font-semibold">
      <?=$user_name ?>
    </span>
  
    <a href="<?= BASE_URL ?>Pages/edit_user.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 ">Edit User</a>
    <a href="<?= BASE_URL ?>API/logout.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 ">Logout</a>
  </div>
</div>
      <?php else: ?>
        <a href="<?= BASE_URL ?>Pages/login.php" class="text-teal-600 tracking-wider uppercase text-base border-2 border-teal-600 py-1 px-4 rounded-lg transition-all duration-300 transform hover:bg-teal-600 hover:text-white">Login</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Second Row -->
  <div class="flex justify-between items-center lg:px-[100px] md:px-[50px] px-8 py-4 relative z-40 bg-white">
    <!-- Logo -->
    <div class="text-4xl tracking-wider uppercase font-bold text-teal-700">Food Fusion</div>

    <!-- Desktop Links -->
    <div class="hidden md:flex space-x-8 text-sm text-gray-900">
      <a href="<?= BASE_URL ?>Pages/community_cookbook.php" class="<?=$nav_link_class?>">Community Cookbook</a>
      <a href="<?= BASE_URL ?>Pages/culinary_resources.php" class="<?=$nav_link_class?>">Culinary Resources</a>
      <a href="<?= BASE_URL ?>Pages/educational_resources.php" class="<?=$nav_link_class?>">Educational Resources</a>
    </div>

    <!-- Mobile Hamburger -->
    <button id="mobileMenuBtn" class="md:hidden cursor-pointer hover:text-teal-500 text-2xl text-gray-700 focus:outline-none">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <!-- Mobile Menu (fullscreen) -->
  <div id="mobileMenu" class="fade-out fixed left-0 w-full h-max bg-white z-50 px-6 py-5 space-y-4 text-gray-900 text-base opacity-90 md:hidden">
    <?php if ($is_logged_in): ?>
      <!-- Profile Section -->
      <div class="md:hidden bg-white px-4 py-3 rounded-md shadow">
  <!-- Profile Info -->
  <div class="flex items-center space-x-3">
    <div class="w-10 h-10 flex items-center justify-center bg-teal-600 text-white rounded-full uppercase font-bold">
      <?=$profile_initial?>
    </div>
    <span class="text-gray-800 font-semibold">
      <?=$user_name ?>
    </span>
  </div>

  <!-- Menu Options -->
  <div class="mt-2 space-y-1">
    <a href="<?= BASE_URL ?>Pages/edit_user.php" class="block text-gray-700 hover:text-teal-600">Edit User</a>
    <a href="<?= BASE_URL ?>API/logout.php" class="block text-gray-700 hover:text-teal-600">Logout</a>
  </div>
</div>
    <?php else: ?>
      <a href="<?= BASE_URL ?>Pages/login.php" class="<?=$nav_link_mobile?>">
        <span class="<?=$vertical_line?>"></span>
        Login
      </a>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      Home
    </a>
    <a href="<?= BASE_URL ?>Pages/recipe_collection.php" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      Recipe Collection
    </a>
    <a href="<?= BASE_URL ?>Pages/about-us.php" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      About Us
    </a>
    <a href="<?= BASE_URL ?>Pages/contact_us.php" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      Contact Us
    </a>

    <hr class="border-gray-200 my-2">

    <a href="<?= BASE_URL ?>Pages/recipe_collection.php" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      Community Cookbook
    </a>
    <a href="<?= BASE_URL ?>Pages/culinary_resources.php" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      Culinary Resources
    </a>
    <a href="<?= BASE_URL ?>Pages/educational_resources.php" class="<?=$nav_link_mobile?>">
      <span class="<?=$vertical_line?>"></span>
      Educational Resources
    </a>
  </div>
</nav>
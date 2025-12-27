


<div class="bg-white relative shadow-lg rounded-xl p-8 w-full max-w-md">


      <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
        <?php if (basename($_SERVER['PHP_SELF']) === 'index.php'): ?>
              Join Us
             <?php else: ?>
              Create an Account 
<?php endif; ?>
      </h2>

      <form action="<?= BASE_URL ?>API/registeration.php" method="POST" class="space-y-5">
        <div>
          <label
            for="first_name"
            class="block text-sm font-medium text-gray-700"
            >First Name</label
          >
          <input
            type="text"
            id="first_name"
            name="first_name"
            required
            class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:outline-none"
          />
        </div>

        <div>
          <label for="last_name" class="block text-sm font-medium text-gray-700"
            >Last Name</label
          >
          <input
            type="text"
            id="last_name"
            name="last_name"
            required
            class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:outline-none"
          />
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700"
            >Email Address</label
          >
          <input
            type="email"
            id="email"
            name="email"
            required
            class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:outline-none"
          />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700"
            >Password</label
          >
          <input
            type="password"
            id="password"
            name="password"
            required
            class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:outline-none"
          />
        </div>

        <button
          type="submit"
          class="w-full bg-teal-500 hover:bg-teal-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200"
        >
          Register
        </button>
      </form>

      <p class="text-sm text-center text-gray-600 mt-4">
        Already have an account?
        <a href="<?= BASE_URL ?>Pages/login.php" class="text-teal-600 hover:underline">Login here</a
        >.
      </p>
      <p class="text-xs text-center text-gray-500 mt-4">
        By registering, I confirm that I have read and agree to the 
        <a href="<?= BASE_URL ?>Pages/terms_&_conditions.php" class="text-teal-600 hover:underline">Terms of Service</a> and 
        <a href="<?= BASE_URL ?>Pages/privacy_policy.php" class="text-teal-600 hover:underline">Privacy Policy</a>.
    </p>
      <?php if (basename($_SERVER['PHP_SELF']) === 'index.php'): ?>
<button onclick="document.getElementById('loginPopup').remove()" class="absolute top-0 right-2 text-teal-400 text-3xl hover:text-teal-600">
  &times;
</button>
<?php endif; ?>
    </div>
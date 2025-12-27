// Mobile Menu Btn

const menuBtn = document.getElementById("mobileMenuBtn");
const mobileMenu = document.getElementById("mobileMenu");

function toggleMenu() {
  const isOpen = mobileMenu.classList.contains("fade-in");

  if (isOpen) {
    mobileMenu.classList.remove("fade-in");
    mobileMenu.classList.add("fade-out");
  } else {
    mobileMenu.classList.remove("fade-out");
    mobileMenu.classList.add("fade-in");
  }
}

menuBtn.addEventListener("click", () => toggleMenu());

// Carousel

const swiper = new Swiper(".swiper", {
  // Optional parameters
  direction: "horizontal",
  loop: true,

  //Auto Play
  autoplay: {
    delay: 5000,
  },

  pagination: {
    el: ".swiper-pagination",
    type: "bullets",
  },

  slidesPerView: 1,
  spaceBetween: 10,
  // Responsive breakpoints
  breakpoints: {
    // when window width is >= 320px
    320: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    // when window width is >= 480px
    480: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
    // when window width is >= 640px
    640: {
      slidesPerView: 4,
      spaceBetween: 60,
    },
  },
});

// Profile dropdown arrow
const toggle = document.getElementById("dropdownToggle");
const dropdown = document.getElementById("userDropdown");

let isDropdownOpen = false;
if (toggle) {
  toggle.addEventListener("click", (e) => {
    e.stopPropagation(); // Prevent click from bubbling
    isDropdownOpen = !isDropdownOpen;
    dropdown.classList.toggle("opacity-100", isDropdownOpen);
    dropdown.classList.toggle("visible", isDropdownOpen);
    dropdown.classList.toggle("opacity-0", !isDropdownOpen);
    dropdown.classList.toggle("invisible", !isDropdownOpen);
  });

  // Close dropdown on click outside
  document.addEventListener("click", () => {
    if (isDropdownOpen) {
      dropdown.classList.remove("opacity-100", "visible");
      dropdown.classList.add("opacity-0", "invisible");
      isDropdownOpen = false;
    }
  });
}
// //Handling Search Filter

document.addEventListener("DOMContentLoaded", () => {
  const filterForm = document.getElementById("filterForm");
  const recipeContainer = document.getElementById("recipeContainer");

  // Function to fetch recipes
  const fetchRecipes = (formData = null) => {
    fetch("../API/fetch_recipes.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((data) => {
        recipeContainer.innerHTML = data; // Update the recipe container with the fetched data
      })
      .catch((error) => console.error("Error:", error));
  };

  // Fetch all recipes on page load
  fetchRecipes();

  // Handle form submission for filtering
  filterForm.addEventListener("submit", (e) => {
    e.preventDefault(); // Prevent form from refreshing the page

    // Collect form data
    const formData = new FormData(filterForm);

    // Fetch filtered recipes
    fetchRecipes(formData);
  });
});

// Cookie

document.addEventListener("DOMContentLoaded", () => {
  const cookieConsent = document.getElementById("cookieConsent");
  const acceptCookies = document.getElementById("acceptCookies");
  const cancelCookies = document.getElementById("cancelCookies");

  // Show the cookie popup after 3 seconds
  if (cookieConsent) {
    setTimeout(() => {
      cookieConsent.classList.remove("hidden");
    }, 3000); // 3000ms = 3 seconds
  }

  // Handle "Accept" button click
  if (acceptCookies) {
    acceptCookies.addEventListener("click", () => {
      cookieConsent.style.display = "none";
    });
  }

  // Handle "Cancel" button click
  if (cancelCookies) {
    cancelCookies.addEventListener("click", () => {
      cookieConsent.style.display = "none";
    });
  }
});

// Community CookBook handle Comment
function toggleComments(postId) {
  const commentSection = document.getElementById(`comments-${postId}`);
  console.log("ment");
  if (commentSection) {
    commentSection.classList.toggle("hidden");
  }
}

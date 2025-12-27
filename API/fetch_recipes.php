
<?php
require_once "recipe_db_connection.php";




// Get filter values from POST request
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$difficulty = isset($_POST['difficulty']) ? intval($_POST['difficulty']) : '';
$dietary = isset($_POST['dietary']) ? intval($_POST['dietary']) : '';
$cuisine = isset($_POST['cuisine']) ? intval($_POST['cuisine']) : ''; // New cuisine filter

// Build the query
$query = "SELECT r.*, d.level AS difficulty, c.cuisine_type AS cuisine, GROUP_CONCAT(dp.diet_name SEPARATOR ', ') AS dietary
          FROM recipe r
          JOIN difficultylevel d ON r.difficulty_level_id = d.difficulty_level_id
          JOIN cuisine c ON r.cuisine_id = c.cuisine_id
          LEFT JOIN recipedietarypreference rdp ON r.recipe_id = rdp.recipe_id
          LEFT JOIN dietarypreference dp ON rdp.diet_id = dp.diet_id
          WHERE 1=1";

// Add filters to the query
if (!empty($search)) {
    $query .= " AND r.title LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if (!empty($difficulty)) {
    $query .= " AND r.difficulty_level_id = " . $conn->real_escape_string($difficulty);
}
if (!empty($dietary)) {
    $query .= " AND dp.diet_id = " . $conn->real_escape_string($dietary);
}

if (!empty($cuisine)) { // Add cuisine filter
    $query .= " AND r.cuisine_id = " . $conn->real_escape_string($cuisine);
}

$query .= " GROUP BY r.recipe_id";

$result = $conn->query($query);

// Generate HTML for the filtered recipes
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="bg-white cursor-pointer rounded-xl shadow-md overflow-hidden group transition duration-300 ease-in-out hover:shadow-[0_4px_20px_rgba(255,255,255,0.5)]">';
        echo '<div class="overflow-hidden">';
        echo '<img src="../' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '" class="w-full h-40 object-cover transform transition duration-300 ease-in-out group-hover:scale-110 group-hover:brightness-110" />';
        echo '</div>';
        echo '<div class="p-4">';
        echo '<span class="inline-block bg-teal-100 text-teal-800 text-xs font-semibold px-2 py-1 rounded-full mb-2">' . htmlspecialchars($row['cuisine']) . '</span>';
        echo '<h3 class="text-xl font-semibold text-gray-900 mb-2">' . htmlspecialchars($row['title']) . '</h3>';
        echo '<p class="text-gray-700 text-sm mb-4">' . htmlspecialchars($row['description']) . '</p>';
        echo '<p class="text-sm text-gray-700 mb-2">Dietary: ' . htmlspecialchars($row['dietary']) . '</p>';
        echo '<div class="flex justify-between text-sm text-gray-700">';
        echo '<p>⏱ ' . htmlspecialchars($row['cooking_time']) . ' mins</p>';
        echo '<p>🔥 ' . htmlspecialchars($row['difficulty']) . '</p>';
        echo '</div>';
        echo '</div>';
        echo '</div>'; 
    }
} else {
    echo '<p class="text-white text-center p-8 text-shadow-md text-shadow-black col-span-4 text-5xl ">No recipes found matching your criteria.</p>';
}

$conn->close();
?>
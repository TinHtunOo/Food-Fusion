<?php
session_start();
require_once '../API/config.php';
require_once '../API/edit_user_process.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Food Fusion</title>
    <?php include '../Script/script_link.php'; ?>
    <link rel="stylesheet" href="../Style/style.css">
</head>
<body class="edit--bg bg-cover bg-center flex items-center justify-center min-h-screen px-4">
    

    <div class="bg-white  rounded-xl shadow-md w-full max-w-md">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">Edit Profile</h2>

            <!-- Display success or error message -->
            <?php if ($message): ?>
                <div class="mb-4 p-3 rounded <?= strpos($message, 'successfully') !== false ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <div>
                    <label for="first_name" class="block text-gray-700 font-medium">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label for="last_name" class="block text-gray-700 font-medium">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label for="email" class="block text-gray-700 font-medium">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <button type="submit" class="bg-teal-500 text-white px-4 py-2 rounded hover:bg-teal-600 transition">Save Changes</button>

            </form>
        </div>
    </div>

   
</body>
</html>
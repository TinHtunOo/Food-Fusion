 <?php
    session_start();
    require_once '../API/config.php';
    require_once "../API/post_process.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Community Cookbook | Food Fusion</title>
  <?php include '../Script/script_link.php';?>
  <link rel="stylesheet" href="../Style/style.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"  />
  
</head>
<body class="bg-white text-gray-900">
        <!-- Navbar -->
<?php include '../Components/Navbar.php'; ?>
<div class="max-w-4xl mx-auto p-6">

<!-- Post Form -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="" method="POST" enctype="multipart/form-data" class=" bg-white p-4 rounded-xl shadow-md mb-6">
                <textarea name="caption" placeholder="Write a caption..." class="w-full h-[50px] p-3 rounded border border-gray-300 mb-3"></textarea>
                
                    <div>

<div class="relative inline-block cursor-pointer bg-yellow-300 hover:bg-yellow-500">
    <label for="file-upload" class="cursor-pointer bg-yellow-300 hover:bg-yellow-500 text-gray-900 font-medium cursor-pointer py-2 px-4 rounded shadow-md transition duration-200">
        Upload Image
    </label>
    <input id="file-upload" type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 ">
</div>                        <button type="submit" class="bg-teal-500 text-white hover:bg-teal-600 cursor-pointer px-4 py-2 rounded">Post</button>
                    </div>
                
            </form>
        <?php else: ?>
            <div class="bg-white p-4 rounded-xl shadow-md mb-6 text-center">
                <p class="text-gray-700">You must <a href="../Pages/login.php" class="text-teal-500 hover:underline">log in</a> to post, like, or comment.</p>
            </div>
        <?php endif; ?>
<div class="space-y-6">
    
    <?php while ($row = $posts->fetch_assoc()): ?>
        <div class="max-w-xl mx-auto bg-white shadow-md rounded-2xl p-4 mb-6">
            <!-- Header: Profile, Name, Time -->
            <div class="flex items-center space-x-4 mb-3">
                <div class="w-8 h-8 text-base rounded-full bg-teal-600 text-white flex items-center justify-center font-bold uppercase">
    <?php echo strtoupper($row['first_name'][0]); ?>
  </div>
                        <div>
                    <h2 class="text-gray-900 font-semibold text-lg"><?= htmlspecialchars($row['first_name']) ?> <?= htmlspecialchars($row['last_name']) ?></h2>
                    <p class="text-gray-500 text-sm">
                          <?= $row['time_ago'] ?>
                    </p> 
                </div>
            </div>

            <!-- Post Content -->
            <p class="text-gray-800 text-base mb-4">
                <?= nl2br(htmlspecialchars($row['caption'])) ?>
            </p>

            <?php if ($row['image']): ?>
                <div class="rounded-xl overflow-hidden mb-4">
                    <img src="../Resources/Images/Uploads/<?= htmlspecialchars($row['image']) ?>" alt="Post Image" class="w-full h-auto object-cover">
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="flex justify-between text-sm text-gray-600 border-t pt-3">
    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" class="inline">
            <input type="hidden" name="like_post_id" value="<?= $row['post_id'] ?>">
            <button type="submit" class="flex items-center space-x-1 hover:text-teal-600 transition cursor-pointer">
                <!-- Like SVG -->
                <span>Like (<?= $row['likes'] ?>)</span>
            </button>
        </form>
        <button class="flex items-center space-x-1 hover:text-teal-600 transition cursor-pointer" onClick="toggleComments(<?= $row['post_id'] ?>)">
            <!-- Comment SVG -->
            <span>Comment</span>
        </button>
        <?php if ($_SESSION['user_id'] == $row['user_id']): // Only show delete for owner ?>
            <form method="POST" class="inline">
                <input type="hidden" name="delete_post_id" value="<?= $row['post_id'] ?>">
                <button type="submit" class="flex items-center cursor-pointer space-x-1 hover:text-red-600 transition">
                    <!-- Delete SVG -->
                    <span>Delete</span>
                </button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <p class="text-gray-500">Likes: <?= $row['likes'] ?></p>
    <?php endif; ?>
</div>

            <!-- Comment Section -->
    <div id="comments-<?= $row['post_id'] ?>" class="hidden mt-4">
    <h3 class="text-gray-900 font-semibold mb-2">Comments</h3>
    <?php foreach ($comments as $comment): ?>
        <?php if ($comment['post_id'] == $row['post_id']): ?>
            <div class="mb-2">
                <p class="text-gray-800"><strong><?= htmlspecialchars($comment['first_name']) ?>:</strong> <?= htmlspecialchars($comment['content']) ?></p>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" class="mt-2">
            <input type="hidden" name="comment_post_id" value="<?= $row['post_id'] ?>">
            <textarea name="content" class="w-full p-2 border rounded mb-2" placeholder="Write a comment..." required></textarea>
            <button type="submit" class="bg-teal-500 text-white px-4 py-2 rounded">Post Comment</button>
        </form>
    <?php else: ?>
        <p class="text-gray-500">You must <a href="../Pages/login.php" class="text-teal-500 hover:underline">log in</a> to comment.</p>
    <?php endif; ?>
</div>
        </div>
    <?php endwhile; ?>
</div>
    </div>
    <!-- Footer -->
<?php include '../Components/Footer.php'; ?>
  <script src="../Script/script.js"></script>
</body>
</html>
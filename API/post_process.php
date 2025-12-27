<?php

$conn = new mysqli('localhost', 'root', '', 'my_database');

// Handle post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['caption'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../Pages/login.php'); // Redirect to login if not logged in
        exit();
    }

    $userId = $_SESSION['user_id'];
    $caption = $conn->real_escape_string($_POST['caption']);
    $image = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../Resources/Images/Uploads/";
        $originalName = basename($_FILES['image']['name']);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION); // Get the file extension
        $uniqueName = uniqid('img_', true) . '.' . $extension; // Generate a unique name
        $targetFile = $targetDir . $uniqueName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $uniqueName; // Save the unique name to the database
        } else {
            die("Error uploading the image.");
        }
    }

    $stmt = $conn->prepare("INSERT INTO Post (user_id, image, caption) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $userId, $image, $caption);
    $stmt->execute();
}

// Handle likes
if (isset($_POST['like_post_id'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../Pages/login.php'); // Redirect to login if not logged in
        exit();
    }

    $userId = $_SESSION['user_id'];
    $postId = (int)$_POST['like_post_id'];

    // Check if the user has already liked the post
    $checkLike = $conn->prepare("SELECT * FROM `Like` WHERE user_id = ? AND post_id = ?");
    $checkLike->bind_param("ii", $userId, $postId);
    $checkLike->execute();
    $result = $checkLike->get_result();

    if ($result->num_rows === 0) {
        // Insert the like if it doesn't exist
        $stmt = $conn->prepare("INSERT INTO `Like` (user_id, post_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $userId, $postId);
        $stmt->execute();
    }
}
// Handle comments
if (isset($_POST['comment_post_id']) && isset($_POST['content'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../Pages/login.php'); // Redirect to login if not logged in
        exit();
    }
    
    $userId = $_SESSION['user_id'];
    $postId = (int)$_POST['comment_post_id'];
    $commentText = $conn->real_escape_string($_POST['content']);
    $stmt = $conn->prepare("INSERT INTO Comment (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $postId, $userId, $commentText);
    $stmt->execute();
}

// Handle post deletion
if (isset($_POST['delete_post_id'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../Pages/login.php');
        exit();
    }

    $postId = (int)$_POST['delete_post_id'];
    $userId = $_SESSION['user_id'];

    // Check if the post belongs to the user
    $stmt = $conn->prepare("SELECT user_id FROM Post WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $stmt->bind_result($ownerId);
    $stmt->fetch();
    $stmt->close();

    if ($ownerId == $userId) {
        $stmt = $conn->prepare("DELETE FROM Post WHERE post_id = ?");
        $stmt->bind_param("i", $postId);
        $stmt->execute();
    }
    // else: do nothing or show an error (optional)
}

// Fetch posts
$posts = $conn->query("SELECT Post.*, Users.first_name, Users.last_name,
        CASE 
            WHEN TIMESTAMPDIFF(MINUTE, post.created_at, NOW()) < 1 
            THEN 'Just now'
            WHEN TIMESTAMPDIFF(MINUTE, post.created_at, NOW()) < 60 
            THEN CONCAT(TIMESTAMPDIFF(MINUTE, post.created_at, NOW()), ' minutes ago') 
            WHEN TIMESTAMPDIFF(HOUR, post.created_at, NOW()) < 24 
            THEN CONCAT(TIMESTAMPDIFF(HOUR, post.created_at, NOW()), ' hours ago') 
            ELSE CONCAT(TIMESTAMPDIFF(DAY, post.created_at, NOW()), ' days ago') 
        END AS time_ago,
    (SELECT COUNT(*) FROM `Like` WHERE post_id = Post.post_id) AS likes
    FROM Post JOIN Users ON Post.user_id = Users.id ORDER BY Post.post_id DESC");

// Fetch comments
$comments = $conn->query("SELECT Comment.*, Users.first_name FROM Comment JOIN Users ON Comment.user_id = Users.id");
?>
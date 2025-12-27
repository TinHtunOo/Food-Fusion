<?php
require_once 'db_connection.php';
$userId = $_SESSION['user_id'];
$message = "";

// Fetch user data
$stmt = $conn->prepare("SELECT first_name, last_name, email FROM Users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $conn->real_escape_string($_POST['first_name']);
    $lastName = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);

    // Update user data in the database
    $updateStmt = $conn->prepare("UPDATE Users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
    $updateStmt->bind_param("sssi", $firstName, $lastName, $email, $userId);

    if ($updateStmt->execute()) {
        $message = "Profile updated successfully!";
        // Update session data
        $_SESSION['user_name'] = $firstName;
        header("Location: ../index.php");
    } else {
        $message = "Error updating profile: " . $conn->error;
    }
}
?>
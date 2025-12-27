<?php
session_start();
require_once 'db_connection.php';

// Handle form POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $first_name = htmlspecialchars(trim($_POST["first_name"]));
    $last_name = htmlspecialchars(trim($_POST["last_name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"]; 
  
    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      die("Invalid email format.");
    }
  
    if (strlen($password) < 6) {
      die("Password must be at least 6 characters.");
    }
  
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
  
    // Prepare SQL insert
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);
  
    if ($stmt->execute()) {
      $_SESSION['success'] = "You have successfully registered!";
        header("Location: ../Pages/login.php");
        exit();
    } else {
      echo "Error: " . $stmt->error;
    }
  
    $stmt->close();
  }
  
  $conn->close();
<?php
session_start();
require_once 'db_connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
    }
    
    if (isset($_SESSION['locked_until']) && time() < $_SESSION['locked_until']) {
        header("Location: ../Pages/Login.php?locked=1");
        exit();
    }

    $email = trim($_POST['email']);
    $password = $_POST['password'];
 $redirectTo = $_POST['redirect_to'] ?? '../index.php';
    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, first_name, last_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    function handle_failed_login() {
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
    
        if ($_SESSION['login_attempts'] >= 3) {
            $_SESSION['locked_until'] = time() + (3 * 60); // Lock for 3 minutes
            header("Location: ../Pages/Login.php?locked=1");
            exit();
        } else {
            header("Location: ../Pages/Login.php?error=1");
            exit();
        }
    }
    

    // Check if email exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Login successful, store user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];

            // Redirect to previous page or home page
            if (strpos($redirectTo, 'register.php') !== false) {
                $redirectTo = '../index.php'; // Redirect to home page
            }
            header("Location: ". $redirectTo);
            exit();
        } else {
            $_SESSION['login_error'] = "Incorrect password.";
            handle_failed_login();
        }
    } else {
        $_SESSION['login_error'] = "No account found with that email.";
        handle_failed_login();
    }

    // Redirect back to login page with error
    header("Location: ../Pages/login.php");
    exit();
} else {
    // Invalid access method
    header("Location: ../Pages/login.php");
    exit();
}



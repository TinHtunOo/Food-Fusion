<?php
session_start();

$_SESSION = [];

session_destroy();

$redirectTo = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../Pages/home.php';
header("Location: $redirectTo");
exit();

<?php
session_start(); 

$email = $_POST['email'];
$password = $_POST['password'];


if ($email === "admin@gmail.com" && $password === "admin123") {
    $_SESSION['admin_logged_in'] = true; 
    $_SESSION['admin_username'] = $email;
    header("Location: admin_dashboard.php"); 
    exit();
} else {
    header("Location: admin_login.html?message=" . urlencode("Invalid email or password.") . "&type=error");
    exit();
}
?>
<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "internship");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Check credentials
$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['user'] = $email; 
    header("Location: login.php"); 
    exit();
} else {
    header("Location: login.php?error=1");
    exit();
}

$conn->close();
?>

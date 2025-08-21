<?php
$conn = new mysqli("localhost", "root", "", "internship");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Check if passwords match
if ($password !== $confirm_password) {
    die("Passwords do not match. <a href='registration.php'>Go back</a>");
}

// Insert data
$sql = "INSERT INTO users (fullname, username, email, phone, gender, dob, password) 
        VALUES ('$fullname', '$username', '$email', '$phone', '$gender', '$dob', '$password')";

if ($conn->query($sql) === TRUE) {
    header("Location: registration.php?success=1");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>

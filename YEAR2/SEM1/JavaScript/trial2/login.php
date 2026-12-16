<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "your_username", "your_password", "my_app");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

// Check if user exists
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $_SESSION['user_id'] = mysqli_fetch_assoc($result)['id'];
    header("Location: dashboard.php");
} else {
    echo "Invalid username or password";
}

mysqli_close($conn);
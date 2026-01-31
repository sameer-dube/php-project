<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullname = trim($_POST['fullname']);
  $username = trim($_POST['username']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match!'); window.location='signup.php';</script>";
    exit();
  }

  $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
  $check->bind_param("s", $username);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "<script>alert('Username already exists! Please log in.'); window.location='login.php';</script>";
    exit();
  }

  $hashed_password = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $fullname, $username, $hashed_password);

  if ($stmt->execute()) {
    echo "<script>alert('Signup successful! Please login now.'); window.location='login.php';</script>";
  } else {
    echo "<script>alert('Error occurred. Please try again.'); window.location='signup.php';</script>";
  }

  $stmt->close();
  $conn->close();
}
?>

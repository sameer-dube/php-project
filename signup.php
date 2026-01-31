<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header("Location: Home.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Signup Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* (Include your CSS here as before) */
  </style>
</head>
<body>
  <!-- Navbar (same as your earlier markup) -->
  <div class="signup-container">
    <img src="images/TGreen.png" alt="Logo" class="logo" />
    <h2>Create Account</h2>
    <form action="signup_process.php" method="POST">
      <input type="text" name="fullname" placeholder="Full Name" required/>
      <input type="text" name="username" placeholder="Username" required/>
      <input type="password" name="password" placeholder="Password" required/>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required/>
      <button type="submit" class="signup-button">Sign Up</button>
    </form>
    <div class="links mt-3">
      <span>Already have an account? <a href="login.php">Log In</a></span>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

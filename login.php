<?php
session_start();
include("connection.php");

/* Show alert if user was redirected for login */
if (isset($_GET['please'])) {
    echo "<script>alert('Please login to continue');</script>";
}

/* Show registration success message */
if (isset($_GET['inserted']) && $_GET['inserted'] === 'yes') {
    echo "<script>alert('Registered successfully! Please login.');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | RentMyRide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="egstyle2.css">

    <style>
        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }
        .success {
            color: green;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body class="body">

<!-- ================= NAVBAR ================= -->
<header>
    <nav class="navbar">
        <div class="logo">RentMyRide</div>
        <ul class="nav-links">
            <li><a href="eghome.php">Home</a></li>
            <li><a href="vehicle.php">Vehicles</a></li>
            <li><a href="register.php">Register</a></li>
        </ul>
    </nav>
</header>

<!-- ================= LOGIN FORM ================= -->
<div class="form-container">
    <h2>Login to RentMyRide</h2>

    <form method="POST" action="logincheck.php">
        <input type="text" name="uname" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <p>Don’t have an account? <a href="register.php">Register</a></p>
    </form>

    <?php
    if (isset($_GET['loged']) && $_GET['loged'] === 'no') {
        echo "<p class='error'>❌ Invalid username or password</p>";
    }

    if (isset($_GET['loged']) && $_GET['loged'] === 'yes') {
        echo "<p class='success'>✅ Login successful</p>";
    }
    ?>
</div>

</body>
</html>

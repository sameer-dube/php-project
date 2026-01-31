<?php
session_start();

// Protect page: redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; }
    .container { width: 80%; margin: auto; padding: 20px; }
    .card { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
    a { text-decoration: none; color: blue; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h1>
    <div class="card"><a href="manage_vehicles.php">🚗 Manage Vehicles</a></div>
    <div class="card"><a href="manage_bookings.php">📖 View Bookings</a></div>
    <div class="card"><a href="manage_users.php">👤 Manage Users</a></div>
    <div class="card"><a href="reports.php">📊 Reports</a></div>
    <div class="card"><a href="admin_logout.php">🚪 Logout</a></div>
  </div>
</body>
</html>

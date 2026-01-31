<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: index.php"); exit(); }
include "config.php";

$result = $conn->query("SELECT * FROM bookings");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Bookings</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Booking Management</h2>
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Customer</th>
      <th>Vehicle</th>
      <th>Days</th>
      <th>Total</th>
      <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['customer_name']) ?> (<?= $row['contact'] ?>)</td>
      <td><?= htmlspecialchars($row['vehicle']) ?></td>
      <td><?= $row['days'] ?></td>
      <td>₹<?= $row['total_amount'] ?></td>
      <td><?= $row['pickup_date'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <br>
  <a href="dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>

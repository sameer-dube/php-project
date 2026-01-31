<?php
session_start();
include "connection.php";
if(!isset($_SESSION['admin'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}
include "config.php";

// Handle Cancel Booking
if (isset($_POST['cancel'])) {
    $id = (int) $_POST['id'];
    $stmt = $con->prepare("UPDATE booking SET status='Cancelled' WHERE b_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_bookings.php");
    exit();
}

// Fetch Bookings
$result = $con->query("SELECT * FROM booking ORDER BY b_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Bookings</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; }
    table { border-collapse: collapse; width: 90%; margin: 20px auto; background: #fff; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background: #333; color: white; }
    .btn { padding: 5px 10px; border: none; cursor: pointer; }
    .btn-cancel { background: red; color: white; }
    .btn-disabled { background: gray; color: #eee; cursor: not-allowed; }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Booking Management</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Customer</th>
      <th>Vehicle</th>
      <th>Days</th>
      <th>Total</th>
      <th>Date</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['b_id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?> (<?= htmlspecialchars($row['p_no']) ?>)</td>
      <td><?= htmlspecialchars($row['vehicle']) ?></td>
      <td><?= $row['duration'] ?></td>
      <td>₹<?= $row['total'] ?></td>
      <td><?= $row['p_date'] ?></td>
      <td><?= $row['status'] ?? 'Pending' ?></td>
      <td>
        <?php if (($row['status'] ?? 'Pending') !== 'Cancelled'): ?>
        <form method="POST" style="display:inline-block;" onsubmit="return confirm('Cancel this booking?');">
          <input type="hidden" name="id" value="<?= $row['b_id'] ?>">
          <button type="submit" name="cancel" class="btn btn-cancel">Cancel</button>
        </form>
        <?php else: ?>
          <button class="btn btn-disabled" disabled>Cancelled</button>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
  <br>
  <div style="text-align:center;">
    <a href="dashboard.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
<?php
session_start();
include 'connection.php';

// Check login session
if (!isset($_SESSION['user'])) {
    die("Unauthorized access!");
}

$user = $_SESSION['user'];

// Fetch bookings for logged-in user
$sql = "SELECT b_id, vehicle, total, p_date, status 
        FROM booking 
        WHERE name = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Bookings</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
    th { background: #333; color: white; }
    button { padding: 6px 12px; background: red; color: white; border: none; cursor: pointer; }
    button:disabled { background: gray; cursor: not-allowed; }
  </style>
</head>
<body>
  <h2>My Bookings</h2>

  <table>
    <tr>
      <th>Vehicle</th>
      <th>Price/Day</th>
      <th>Booking Date</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
      <tr id="row-<?php echo $row['b_id']; ?>">
        
        <td><?php echo htmlspecialchars($row['vehicle']); ?></td>
        <td>₹<?php echo htmlspecialchars($row['total']); ?>/day</td>
        <td><?php echo htmlspecialchars($row['p_date']); ?></td>

        <td id="status-<?php echo $row['b_id']; ?>" style="font-weight: bold;">
          <?php echo ucfirst($row['status']); ?>
        </td>

        <td>
          <?php if($row['status'] == 'confirmed') { ?>
            <button onclick="cancelBooking(<?php echo $row['b_id']; ?>)">Cancel</button>
          <?php } else { ?>
            <button disabled>Cancelled</button>
          <?php } ?>
        </td>

      </tr>
    <?php } ?>

  </table>

  <script>
    function cancelBooking(bookingId) {
      if(confirm("Are you sure you want to cancel this booking?")) {
        
        fetch('cancel_booking.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'booking_id=' + bookingId
        })
        .then(response => response.text())
        .then(data => {

          if(data.trim() === 'success') {
            document.getElementById('status-' + bookingId).innerText = 'Cancelled';

            const btn = document.querySelector('#row-' + bookingId + ' button');
            btn.disabled = true;
            btn.innerText = 'Cancelled';
          } else {
            alert('Failed to cancel booking.');
          }

        });
      }
    }
  </script>

</body>
</html>

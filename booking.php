<?php
session_start();
include("connection.php");

/* Login check */
if (!isset($_SESSION['user'])) {
    header("Location: login.php?please=yes");
    exit();
}

/* Get vehicle ID */
$vid = $_GET['vid'] ?? null;
$vehicle = null;

/* Fetch selected vehicle */
if ($vid) {
    $stmt = $con->prepare("SELECT * FROM vehicle WHERE v_id = ?");
    $stmt->bind_param("i", $vid);
    $stmt->execute();
    $vehicle = $stmt->get_result()->fetch_assoc();
}

/* Fetch all vehicles for dropdown */
$allVehicles = $con->query("SELECT * FROM vehicle");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Vehicle | RentMyRide</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="egstyle.css">

<style>
.form-container{
  max-width:600px;
  margin:80px auto;
  background:#fff;
  padding:30px;
  border-radius:10px;
}
.form-container input,
.form-container select{
  width:100%;
  padding:10px;
  margin:8px 0;
}
.btn{
  background:#f9c842;
  padding:10px;
  font-weight:bold;
  border:none;
  border-radius:5px;
}
</style>
</head>

<body style="background:url('bg.png.png') center/cover no-repeat">

<header>
  <nav class="navbar">
    <div class="logo">RentMyRide</div>
    <ul class="nav-links">
      <li><a href="eghome.php">Home</a></li>
      <li><a href="vehicle.php">Vehicles</a></li>
    </ul>
  </nav>
</header>

<div class="form-container">
<h2>Book Your Ride</h2>

<form method="post" action="bookcheck.php">

  <input type="text" name="name" placeholder="Full Name" required>
  <input type="number" name="age" placeholder="Age" required>
  <input type="tel" name="phone" placeholder="Phone" required>
  <input type="email" name="email" placeholder="Email" required>

  <label>Select Vehicle</label>
  <select name="v_id" id="vehicle" required>
    <option value="">-- Select Vehicle --</option>
    <?php while($row = $allVehicles->fetch_assoc()): ?>
      <option value="<?= $row['v_id'] ?>"
        data-rent="<?= $row['rent'] ?>"
        <?= ($vehicle && $row['v_id']==$vehicle['v_id'])?'selected':'' ?>>
        <?= htmlspecialchars($row['name']) ?> (₹<?= $row['rent'] ?>/day)
      </option>
    <?php endwhile; ?>
  </select>

  <label>Pickup Date</label>
  <input type="date" name="pickup_date" required>

  <label>Duration (Days)</label>
  <input type="number" id="days" name="days" min="1" value="1" required>

  <label>Total Amount</label>
  <input type="text" id="total" name="total" readonly>

  <button type="submit" class="btn">Confirm Booking</button>
</form>
</div>

<script>
const vehicle = document.getElementById("vehicle");
const days = document.getElementById("days");
const total = document.getElementById("total");

function calculateTotal(){
  const rate = vehicle.options[vehicle.selectedIndex]?.dataset.rent || 0;
  total.value = rate * (days.value || 1);
}

vehicle.addEventListener("change", calculateTotal);
days.addEventListener("input", calculateTotal);
calculateTotal();
</script>

<footer>
<p style="text-align:center;color:white;">© 2025 RentMyRide</p>
</footer>

</body>
</html>

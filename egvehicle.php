<?php
session_start();
include("connection.php");

/* Fetch cars */
$cars = $con->prepare("SELECT * FROM vehicle WHERE category='car'");
$cars->execute();
$carsResult = $cars->get_result();

/* Fetch bikes */
$bikes = $con->prepare("SELECT * FROM vehicle WHERE category='bike'");
$bikes->execute();
$bikesResult = $bikes->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Vehicles | RentMyRide</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="egstyle.css">

<style>
body{
  margin:0;
  font-family:Arial, sans-serif;
  background:url('bg.png.png') center/cover fixed no-repeat;
}
header{
  background:rgba(0,0,0,0.7);
  padding:15px 20px;
}
.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  color:white;
}
.nav-links{
  list-style:none;
  display:flex;
  gap:20px;
}
.nav-links a{
  color:white;
  text-decoration:none;
  font-weight:bold;
}
.vehicle-cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:15px;
  max-width:1200px;
  margin:auto;
}
.card{
  background:#fff;
  border-radius:10px;
  padding:15px;
  text-align:center;
  transition:0.3s;
}
.card:hover{
  transform:scale(1.05);
}
.card img{
  width:100%;
  height:160px;
  object-fit:contain;
}
.btn{
  display:inline-block;
  padding:8px 14px;
  background:#f9c842;
  color:#000;
  border-radius:5px;
  font-weight:bold;
  text-decoration:none;
}
.btn:hover{
  background:#ffde59;
}
.section-title{
  text-align:center;
  color:white;
  margin:30px 0 15px;
}
footer{
  background:rgba(0,0,0,0.8);
  color:white;
  text-align:center;
  padding:10px;
  margin-top:30px;
}
</style>
</head>

<body>

<header>
  <nav class="navbar">
    <div class="logo">RentMyRide</div>
    <ul class="nav-links">
      <li><a href="eghome.php">Home</a></li>
      <li><a href="vehicle.php">Vehicles</a></li>
      <li><a href="booking.php">Book Now</a></li>
    </ul>
  </nav>
</header>

<h2 class="section-title">Cars</h2>
<div class="vehicle-cards">
<?php while($row = $carsResult->fetch_assoc()): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($row['image']) ?>">
    <h4><?= htmlspecialchars($row['name']) ?></h4>
    <p>₹<?= $row['rent'] ?>/day</p>

    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='customer'): ?>
      <a href="booking.php?vid=<?= $row['v_id'] ?>" class="btn">Book Now</a>
    <?php elseif(isset($_SESSION['role']) && $_SESSION['role']=='owner'): ?>
      <p style="color:gray;">Owner cannot book</p>
    <?php else: ?>
      <a href="login.php?please=yes" class="btn">Login to Book</a>
    <?php endif; ?>
  </div>
<?php endwhile; ?>
</div>

<h2 class="section-title">Bikes</h2>
<div class="vehicle-cards">
<?php while($row = $bikesResult->fetch_assoc()): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($row['image']) ?>">
    <h4><?= htmlspecialchars($row['name']) ?></h4>
    <p>₹<?= $row['rent'] ?>/day</p>

    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='customer'): ?>
      <a href="booking.php?vid=<?= $row['v_id'] ?>" class="btn">Book Now</a>
    <?php elseif(isset($_SESSION['role']) && $_SESSION['role']=='owner'): ?>
      <p style="color:gray;">Owner cannot book</p>
    <?php else: ?>
      <a href="login.php?please=yes" class="btn">Login to Book</a>
    <?php endif; ?>
  </div>
<?php endwhile; ?>
</div>

<footer>
  <p>&copy; 2025 RentMyRide</p>
</footer>

</body>
</html>

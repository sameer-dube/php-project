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
/* Navbar */
    header {
      background:#1e1e2f; color:#fff;
      padding:15px 40px; position:sticky; top:0; z-index:1000;
    }
    .navbar { display:flex; justify-content:space-between; align-items:center; }
    .logo { font-size:1.6rem; font-weight:700; }

    .nav-links { display:flex; gap:25px; }
    .nav-links a { color:#fff; font-weight:500; position:relative; }
    .nav-links a::after {
      content:""; position:absolute; width:0; height:2px;
      left:0; bottom:-5px; background:#00d084; transition:0.3s;
    }
    .nav-links a:hover::after { width:100%; }

    .menu-toggle { display:none; flex-direction:column; cursor:pointer; gap:5px; }
    .menu-toggle div { width:28px; height:3px; background:#fff; }

    @media(max-width:768px){
      .nav-links {
        position:absolute; top:65px; right:0;
        background:#1e1e2f; flex-direction:column;
        width:220px; display:none; padding:20px 0;
      }
      .nav-links.active { display:flex; }
      .menu-toggle { display:flex; }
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

<!-- NAVBAR -->
<header>
  <nav class="navbar">
    <div class="logo">RentMyRide</div>

    <div class="menu-toggle" onclick="toggleMenu()">
      <div></div><div></div><div></div>
    </div>

    <ul class="nav-links" id="navLinks">
  <li><a href="eghome.php">Home</a></li>

  <!-- Vehicles visible to everyone -->
  <li><a href="vehicle.php">Vehicles</a></li>

  <?php if(isset($_SESSION['user'])): ?>

    <?php if($_SESSION['role'] == 'customer'): ?>
      <li><a href="booking.php">Book Now</a></li>
      <li><a href="my_booking.php">My Bookings</a></li>

    <?php elseif($_SESSION['role'] == 'owner'): ?>
      <li><a href="add_vehicle.php">Add Vehicle</a></li>
      <li><a href="my_vehicles.php">My Vehicles</a></li>
      <li><a href="owner_bookings.php">Bookings</a></li>
    <?php endif; ?>

    <li><a href="logout.php">Logout</a></li>

  <?php else: ?>
    <li><a href="login.php">Login</a></li>
    <li><a href="register.php">Register</a></li>
  <?php endif; ?>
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
    <br>
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='customer'): ?>
      <a href="booking.php?vid=<?= $row['v_id'] ?>" class="btn">Book Now</a>
    <?php elseif(isset($_SESSION['role']) && $_SESSION['role']=='owner'): ?>
      <p style="color:gray;">Owner cannot book</p>
    <?php else: ?>
      <br>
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
    <br>
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='customer'): ?>
      <a href="booking.php?vid=<?= $row['v_id'] ?>" class="btn">Book Now</a>
    <?php elseif(isset($_SESSION['role']) && $_SESSION['role']=='owner'): ?>
      <p style="color:gray;">Owner cannot book</p>
    <?php else: ?>
      <br>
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

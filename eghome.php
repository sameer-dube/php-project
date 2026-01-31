<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>RentMyRide | Vehicle Rental System</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/2d3e5e0d6a.js" crossorigin="anonymous"></script>

  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Poppins',sans-serif; background:#f8f9fa; color:#333; }
    a { text-decoration:none; color:inherit; }
    ul { list-style:none; }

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

    /* Hero */
    .hero {
      height:100vh;
      background:url('bg.png.png') center/cover no-repeat;
      display:flex; justify-content:center; align-items:center;
      text-align:center; color:#fff; position:relative;
    }
    .hero::before {
      content:""; position:absolute; inset:0;
      background:rgba(0,0,0,0.55);
    }
    .hero-content { position:relative; z-index:1; }
    .hero h1 { font-size:3rem; margin-bottom:20px; }
    .hero p { font-size:1.2rem; margin-bottom:30px; }

    .btn {
      background:#f9c842; color:#170f0f;
      padding:12px 28px; border-radius:25px;
      font-weight:600; margin:8px; display:inline-block;
    }
    .btn:hover { background:#ffde59; }

    /* Sections */
    section { padding:70px 20px; text-align:center; }
    .services, .vehicles { background:#fff; }
    .services h2, .vehicles h2 { margin-bottom:40px; }

    .service-boxes, .vehicle-cards {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
      gap:25px;
    }
    .service, .card {
      background:#f1f1f1;
      padding:30px; border-radius:12px;
    }
    .service i { font-size:2rem; color:#00d084; margin-bottom:15px; }
    .card img {
      width:100%; height:180px;
      object-fit:cover; border-radius:8px;
    }

    .testimonials { background:#1e1e2f; color:#fff; }
    footer {
      background:#111; color:#bbb;
      padding:25px; text-align:center;
    }
    .socials i { margin:0 8px; color:#bbb; }
  </style>
</head>

<body>

<!-- Alerts -->
<?php
if(isset($_GET['loged']) && $_GET['loged']=='yes'){
  echo "<script>alert('Login successful');</script>";
}
if(isset($_GET['loged']) && $_GET['loged']=='no'){
  echo "<script>alert('Login failed');</script>";
}
?>

<!-- NAVBAR -->
<header>
  <nav class="navbar">
    <div class="logo">RentMyRide</div>

    <div class="menu-toggle" onclick="toggleMenu()">
      <div></div><div></div><div></div>
    </div>

    <ul class="nav-links" id="navLinks">
  <li><a href="#hero">Home</a></li>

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

<!-- HERO -->
<section id="hero" class="hero">
  <div class="hero-content">
    <h1>Rent or List Vehicles Easily</h1>
    <p>Book vehicles or earn by renting your own</p>

    <?php if(!isset($_SESSION['user'])): ?>
      <a href="vehicle.php" class="btn">Rent a Vehicle</a>
      <a href="register.php" class="btn">List Your Vehicle</a>

    <?php elseif($_SESSION['role']=='customer'): ?>
      <a href="vehicle.php" class="btn">Browse Vehicles</a>

    <?php elseif($_SESSION['role']=='owner'): ?>
      <a href="add_vehicle.php" class="btn">Add Your Vehicle</a>

    <?php endif; ?>
  </div>
</section>

<!-- SERVICES -->
<section class="services">
  <h2>Why Choose Us</h2>
  <div class="service-boxes">
    <div class="service">
      <i class="fas fa-car"></i>
      <h3>Rent Vehicles</h3>
      <p>Affordable daily rental plans</p>
    </div>
    <div class="service">
      <i class="fas fa-upload"></i>
      <h3>List Your Vehicle</h3>
      <p>Earn money from your unused vehicle</p>
    </div>
    <div class="service">
      <i class="fas fa-headset"></i>
      <h3>24/7 Support</h3>
      <p>We’re here whenever you need</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p>&copy; 2025 RentMyRide | All Rights Reserved</p>
  <div class="socials">
    <i class="fab fa-facebook"></i>
    <i class="fab fa-instagram"></i>
    <i class="fab fa-twitter"></i>
  </div>
</footer>

<script>
function toggleMenu(){
  document.getElementById('navLinks').classList.toggle('active');
}
</script>

</body>
</html>

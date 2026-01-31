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

  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/2d3e5e0d6a.js" crossorigin="anonymous"></script>

  <style>
    /* Reset + Base */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; line-height: 1.6; color: #333; background: #f8f9fa; }
    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    /* Navbar */
    header {
      background: #1e1e2f;
      color: #fff;
      padding: 15px 40px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .navbar { display: flex; justify-content: space-between; align-items: center; }
    .logo { font-size: 1.6rem; font-weight: bold; cursor: pointer; }

    .nav-links { display: flex; gap: 25px; }
    .nav-links a {
      color: #fff; font-weight: 500; position: relative; transition: 0.3s;
    }
    .nav-links a::after {
      content: "";
      position: absolute;
      width: 0; height: 2px;
      left: 0; bottom: -5px;
      background: #00d084;
      transition: width 0.3s;
    }
    .nav-links a:hover::after { width: 100%; }

    /* Hamburger */
    .menu-toggle {
      display: none; flex-direction: column; cursor: pointer; gap: 5px;
    }
    .menu-toggle div {
      width: 28px; height: 3px;
      background: #fff; border-radius: 2px;
    }

    @media(max-width: 768px) {
      .nav-links {
        position: absolute; top: 65px; right: 0;
        background: #1e1e2f; flex-direction: column;
        width: 220px; text-align: center;
        display: none; padding: 20px 0;
      }
      .nav-links.active { display: flex; }
      .menu-toggle { display: flex; }
    }

    /* Hero Section */
    .hero {
      position: relative;
      background: url('bg.png.png') center/cover no-repeat;
      height: 100vh; display: flex; justify-content: center; align-items: center;
      text-align: center; color: #fff;
    }
    .hero::before {
      content: ""; position: absolute; inset: 0;
      background: rgba(0,0,0,0.5);
    }
    .hero-content { position: relative; z-index: 1; }

    /* ⭐ 3D H1 Title Animation ⭐ */
    .hero-3d {
      font-size: 3rem;
      font-weight: 700;
      color: #fff;
      text-shadow:
        1px 1px 0 #00d084,
        3px 3px 0 #009f67,
        5px 5px 12px rgba(0,0,0,0.6);
      transform-style: preserve-3d;
      animation: float3D 4s ease-in-out infinite;
    }

    @keyframes float3D {
      0% {
        transform: perspective(600px) rotateX(0deg) rotateY(0deg) translateY(0);
      }
      50% {
        transform: perspective(600px) rotateX(10deg) rotateY(-10deg) translateY(-15px);
      }
      100% {
        transform: perspective(600px) rotateX(0deg) rotateY(0deg) translateY(0);
      }
    }

    .hero p { font-size: 1.2rem; margin-bottom: 30px; }

    .btn {
      background: #f9c842; color: #170f0fff;
      padding: 12px 28px; border-radius: 25px;
      font-weight: bold; transition: 0.3s;
      display: inline-block;
    }
    .btn:hover { background: #ffde59; }

    /* Services */
    .services { text-align: center; padding: 70px 20px; background: #fff; }
    .services h2 { margin-bottom: 40px; font-size: 2rem; }
    .service-boxes {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }
    .service {
      background: #f1f1f1; padding: 30px; border-radius: 12px;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .service:hover { transform: translateY(-8px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
    .service i { font-size: 2rem; color: #00d084; margin-bottom: 15px; }

    /* Vehicles */
    .vehicles { padding: 70px 20px; background: #f9fafc; text-align: center; }
    .vehicles h2 { font-size: 2rem; margin-bottom: 40px; }
    .vehicle-cards {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 25px;
    }
    .card {
      background: #fff; padding: 20px; border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card img {
      width: 100%; height: 180px;
      object-fit: cover; border-radius: 8px;
      transition: transform 0.4s;
    }
    .card:hover { transform: translateY(-6px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    .card:hover img { transform: scale(1.05); }
    .card h4 { margin: 15px 0 5px; }

    /* Testimonials */
    .testimonials { background: #1e1e2f; color: #fff; padding: 70px 20px; text-align: center; }
    .testimonials h2 { margin-bottom: 40px; }
    .testimonial-box {
      max-width: 700px; margin: auto; padding: 25px;
      background: rgba(255,255,255,0.08); border-radius: 12px;
      margin-bottom: 20px;
    }
    .testimonial-box span { display: block; margin-top: 10px; font-style: italic; color: #ddd; }

    /* Footer */
    footer {
      background: #111; color: #bbb;
      text-align: center; padding: 25px;
      font-size: 0.9rem;
    }
    footer a { color: #00d084; margin: 0 8px; }
    footer a:hover { text-decoration: underline; }
    .socials i { margin: 0 8px; color: #bbb; transition: 0.3s; }
    .socials i:hover { color: #00d084; }
  </style>
</head>

<body>

<?php
if(isset($_GET['loged']) && $_GET['loged'] == 'no'){
  echo "<script>alert('logg in failed!.');</script>";
}
if(isset($_GET['loged']) && $_GET['loged'] == 'yes'){
  echo "<script>alert('log in successfully!.');</script>";
}
?>

<header>
  <nav class="navbar">
    <div class="logo">RentMyRide</div>
    <div class="menu-toggle" onclick="toggleMenu()">
      <div></div><div></div><div></div>
    </div>

    <ul class="nav-links" id="navLinks">
      <li><a href="#hero">Home</a></li>
      <li><a href="#vehicles">Vehicles</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="booking.php">Book Now</a></li>

      <?php if (isset($_SESSION['user'])): ?>
        <li><a href="my_booking.php">My Bookings</a></li>  
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<!-- HERO SECTION -->
<section id="hero" class="hero">
  <div class="hero-content">
    <h1 class="hero-3d">Rent the Ride You Deserve</h1>
    <p>Wide selection of cars & bikes. Affordable rates. Easy Booking.</p>
    <a href="#vehicles" class="btn">Explore Vehicles</a>
    <a href="booking.php" class="btn" style="margin-left:15px;">Book Now</a>
  </div>
</section>

<!-- SERVICES -->
<section id="services" class="services">
  <h2>Why Choose Us</h2>
  <div class="service-boxes">
    <div class="service">
      <i class="fas fa-car"></i>
      <h3>Wide Range</h3>
      <p>Choose from bikes, hatchbacks, sedans, SUVs & more.</p>
    </div>
    <div class="service">
      <i class="fas fa-calendar-check"></i>
      <h3>Easy Booking</h3>
      <p>Book in minutes with our user-friendly interface.</p>
    </div>
    <div class="service">
      <i class="fas fa-headset"></i>
      <h3>24/7 Support</h3>
      <p>Get assistance anytime during your rental period.</p>
    </div>
  </div>
</section>

<!-- VEHICLES -->
<section id="vehicles" class="vehicles">
  <h2>Available Vehicles</h2>
  <div class="vehicle-cards">
    <div class="card">
      <img src="Mini-Cooper-Convertible.png" alt="Mini Cooper">
      <h4>Mini Cooper</h4>
      <p>₹1500/day</p>
      <a href="booking.php" class="btn">Book Now</a>
    </div>
    <div class="card">
      <img src="5.png" alt="Yamaha FZ5">
      <h4>Yamaha FZ5</h4>
      <p>₹700/day</p>
      <a href="booking.php" class="btn">Book Now</a>
    </div>
    <div class="card">
      <img src="Mahindra-Bolero.png" alt="Mahindra Bolero">
      <h4>Mahindra Bolero</h4>
      <p>₹1000/day</p>
      <a href="booking.php" class="btn">Book Now</a>
    </div>
    <div class="card">
      <img src="1.png" alt="Royal Enfield">
      <h4>Royal Enfield</h4>
      <p>₹2000/day</p>
      <a href="booking.php" class="btn">Book Now</a>
    </div>
  </div>
  <br>
  <a href="vehicle.php" class="btn">Explore More Vehicles</a>
</section>

<!-- TESTIMONIALS -->
<section id="testimonial" class="testimonials">
  <h2>What Our Customers Say</h2>
  <div class="testimonial-box">
    <p>“Excellent service! Smooth booking and a very clean vehicle.”</p>
    <span>- Aman S, Surat</span>
  </div>
  <div class="testimonial-box">
    <p>“Affordable prices and great range of options. Highly recommend!”</p>
    <span>- Riya M, Vadodara</span>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p>&copy; 2025 RentMyRide | All rights reserved.</p>
  <div class="socials">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
  </div>
</footer>

<!-- JS -->
<script>
function toggleMenu() {
  document.getElementById('navLinks').classList.toggle('active');
}

/* ⭐ 3D Mouse Move Effect for H1 ⭐ */
document.addEventListener("mousemove", (e) => {
  const title = document.querySelector(".hero-3d");
  const x = (window.innerWidth / 2 - e.clientX) / 40;
  const y = (window.innerHeight / 2 - e.clientY) / 40;

  title.style.transform =
    `perspective(600px) rotateX(${y}deg) rotateY(${x}deg)`;
});
</script>

</body>
</html>

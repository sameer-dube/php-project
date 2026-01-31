<?php
session_start();
include("connection.php");

/* Only owner allowed */
if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php?please=yes");
    exit();
}

$msg = "";

/* Handle form submit */
if (isset($_POST['add_vehicle'])) {

    $name      = trim($_POST['name']);
    $rent      = (int)$_POST['rent'];
    $category  = $_POST['category'];
    $owner_id  = $_SESSION['uid'];

    /* Image */
    $imgName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $imgExt  = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp'];
    $newImg  = uniqid("veh_") . "." . $imgExt;

    if (!$name || !$rent || !$category || !$imgName) {
        $msg = "❌ All fields are required.";
    }
    elseif (!in_array($imgExt, $allowed)) {
        $msg = "❌ Only JPG, PNG, WEBP allowed.";
    }
    else {

        if (move_uploaded_file($tmpName, "$newImg")) {

            $stmt = $con->prepare(
                "INSERT INTO vehicle (name, rent, image, category, owner_id)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sissi", $name, $rent, $newImg, $category, $owner_id);

            if ($stmt->execute()) {
                $msg = "✅ Vehicle added successfully!";
            } else {
                $msg = "❌ Database error.";
            }
            $stmt->close();

        } else {
            $msg = "❌ Image upload failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Vehicle | RentMyRide</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{font-family:Arial;background:#f4f6f9;}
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

.box{
    width:420px;
    margin:60px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
}
h2{text-align:center;}
input,select,button{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    background:#1e1e2f;
    color:#fff;
    border:none;
    cursor:pointer;
}
.msg{text-align:center;margin-bottom:10px;}
.success{color:green;}
.error{color:red;}
.back{text-align:center;margin-top:10px;}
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

<div class="box">
<h2>Add Vehicle</h2>

<?php if($msg): ?>
<p class="msg <?= str_contains($msg,'✅')?'success':'error' ?>">
<?= $msg ?>
</p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Vehicle Name" required>

    <input type="number" name="rent" placeholder="Rent per day" required>

    <select name="category" required>
        <option value="">Select Category</option>
        <option value="car">Car</option>
        <option value="bike">Bike</option>
    </select>

    <input type="file" name="image" required>

    <button type="submit" name="add_vehicle">Add Vehicle</button>
</form>

<div class="back">
<a href="eghome.php">⬅ Back to Home</a>
</div>
</div>

</body>
</html>

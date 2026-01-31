<?php
session_start();
include("connection.php");

/* Allow only owner */
if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php?please=yes");
    exit();
}

$owner_id = $_SESSION['uid'];

/* Delete vehicle */
if (isset($_GET['delete'])) {
    $vid = (int)$_GET['delete'];

    $stmt = $con->prepare(
        "DELETE FROM vehicle WHERE v_id = ? AND owner_id = ?"
    );
    $stmt->bind_param("ii", $vid, $owner_id);
    $stmt->execute();
    $stmt->close();

    header("Location: my_vehicles.php");
    exit();
}

/* Fetch owner's vehicles */
$stmt = $con->prepare(
    "SELECT * FROM vehicle WHERE owner_id = ? ORDER BY v_id DESC"
);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Vehicles | RentMyRide</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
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

body{
    font-family: Arial;
    background:#f4f6f9;
}
/*.container{
    width:90%;
    margin:40px auto;
}*/
h2{
    text-align:center;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}
th,td{
    padding:12px;
    border:1px solid #ccc;
    text-align:center;
}
th{
    background:#1e1e2f;
    color:#fff;
}
img{
    width:120px;
    height:70px;
    object-fit:cover;
    border-radius:6px;
}
.btn{
    padding:6px 12px;
    text-decoration:none;
    color:#fff;
    border-radius:4px;
}
.edit{ background:#f0ad4e; }
.delete{ background:#d9534f; }
.top{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}
.top a{
    background:#1e1e2f;
    color:#fff;
    padding:8px 14px;
    border-radius:5px;
    text-decoration:none;
}
.empty{
    text-align:center;
    padding:20px;
}
</style>
</head>

<body>

<div class="container">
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
<br>
<div class="top">
    <h2>My Vehicles</h2>
    <a href="add_vehicle.php">➕ Add Vehicle</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Rent / Day</th>
    <th>Category</th>
    <th>Actions</th>
</tr>

<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['v_id'] ?></td>
        <td>
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>">
        </td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td>₹ <?= $row['rent'] ?></td>
        <td><?= ucfirst($row['category']) ?></td>
        <td>
            <a href="edit_vehicle.php?id=<?= $row['v_id'] ?>" class="btn edit">Edit</a>
            <a href="my_vehicles.php?delete=<?= $row['v_id'] ?>"
               onclick="return confirm('Delete this vehicle?')"
               class="btn delete">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="empty">No vehicles added yet.</td>
    </tr>
<?php endif; ?>

</table>

<br>
<a href="eghome.php">⬅ Back to Home</a>

</div>

</body>
</html>

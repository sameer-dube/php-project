<?php
session_start();
include("connection.php");

// Check admin login
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Add Vehicle
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $rent = $_POST['rent'];
    $query = "INSERT INTO vehicles (name, rent) VALUES ('$name', '$rent')";
    mysqli_query($conn, $query);
    header("Location: manage_vehicles.php");
    exit();
}

// Handle Delete Vehicle
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM vehicles WHERE id=$id");
    header("Location: manage_vehicles.php");
    exit();
}

// Handle Update Vehicle
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $rent = $_POST['rent'];
    mysqli_query($conn, "UPDATE vehicles SET name='$name', rent='$rent' WHERE id=$id");
    header("Location: manage_vehicles.php");
    exit();
}

// Fetch all vehicles
$result = mysqli_query($conn, "SELECT * FROM vehicles");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Vehicles</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 80%; margin: auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 10px; }
        .form-box { background: white; padding: 20px; border-radius: 5px; }
        .btn { padding: 5px 10px; margin: 2px; text-decoration: none; }
        .btn-danger { background: red; color: white; }
        .btn-edit { background: orange; color: white; }
        .btn-add { background: green; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Vehicles</h2>

    <!-- Add Vehicle Form -->
    <div class="form-box">
        <h3>Add Vehicle</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Vehicle Name" required>
            <input type="number" name="rent" placeholder="Rent per day" required>
            <button type="submit" name="add" class="btn btn-add">Add</button>
        </form>
    </div>

    <!-- Vehicle Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Vehicle Name</th>
            <th>Rent (₹/day)</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['rent']; ?></td>
            <td>
                <!-- Edit Form -->
                <form method="POST" style="display:inline-block;">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <input type="text" name="name" value="<?= $row['name']; ?>" required>
                    <input type="number" name="rent" value="<?= $row['rent']; ?>" required>
                    <button type="submit" name="update" class="btn btn-edit">Update</button>
                </form>
                
                <!-- Delete -->
                <a href="manage_vehicles.php?delete=<?= $row['id']; ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Delete this vehicle?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>

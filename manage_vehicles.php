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
    $name = trim($_POST['name']);
    $rent = (int) $_POST['rent'];

    $stmt = $con->prepare("INSERT INTO vehicle1 (name, rent) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $rent);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_vehicles.php");
    exit();
}

// Handle Delete Vehicle (POST safer than GET)
if (isset($_POST['delete'])) {
    $id = (int) $_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM vehicles WHERE v_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_vehicles.php");
    exit();
}

// Handle Update Vehicle
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $rent = (int) $_POST['rent'];

    $stmt = $con->prepare("UPDATE vehicle SET name=?, rent=? WHERE v_id=?");
    $stmt->bind_param("sii", $name, $rent, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_vehicles.php");
    exit();
}

// Fetch all vehicles
$result = $con->query("SELECT * FROM vehicle ORDER BY v_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Vehicles</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 80%; margin: auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 10px; text-align: center; }
        .form-box { background: white; padding: 20px; border-radius: 5px; }
        .btn { padding: 5px 10px; margin: 2px; text-decoration: none; border: none; cursor: pointer; }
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
            <input type="number" name="rent" placeholder="Rent per day" min="1" required>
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
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['v_id']); ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['rent']); ?></td>
            <td>
                <!-- Edit Form -->
                <form method="POST" style="display:inline-block;">
                    <input type="hidden" name="id" value="<?= $row['v_id']; ?>">
                    <input type="text" name="name" value="<?= htmlspecialchars($row['name']); ?>" required>
                    <input type="number" name="rent" value="<?= htmlspecialchars($row['rent']); ?>" min="1" required>
                    <button type="submit" name="update" class="btn btn-edit">Update</button>
                </form>

                <!-- Delete Form -->
                <form method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this vehicle?');">
                    <input type="hidden" name="delete_id" value="<?= $row['v_id']; ?>">
                    <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>

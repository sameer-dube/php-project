<?php
session_start();
include "connection.php";
include "config.php";

/* Admin authentication */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* DELETE USER */
if (isset($_POST['delete'])) {
    $id = (int) $_POST['id'];

    $stmt = $con->prepare("DELETE FROM registration WHERE r_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_users.php");
    exit();
}

/* UPDATE USER */
if (isset($_POST['update'])) {
    $id     = (int) $_POST['id'];
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $uname  = trim($_POST['uname']);

    $stmt = $con->prepare(
        "UPDATE registration 
         SET name = ?, email = ?, u_name = ?
         WHERE r_id = ?"
    );
    $stmt->bind_param("sssi", $name, $email, $uname, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_users.php");
    exit();
}

/* FETCH USERS */
$result = $con->query("SELECT * FROM registration ORDER BY r_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .container {
            width: 90%;
            margin: auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #333;
            color: #fff;
        }
        input[type=text],
        input[type=email] {
            width: 160px;
            padding: 5px;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            cursor: pointer;
            color: #fff;
        }
        .btn-update {
            background: orange;
        }
        .btn-delete {
            background: red;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Manage Users</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['r_id']; ?></td>

            <!-- UPDATE FORM -->
            <form method="POST">
                <td>
                    <input type="text" name="name"
                           value="<?= htmlspecialchars($row['name']); ?>" required>
                </td>
                <td>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($row['email']); ?>" required>
                </td>
                <td>
                    <input type="text" name="uname"
                           value="<?= htmlspecialchars($row['u_name']); ?>" required>
                </td>
                <td>
                    <input type="hidden" name="id" value="<?= $row['r_id']; ?>">
                    <button type="submit" name="update" class="btn btn-update">
                        Update
                    </button>
            </form>

            <!-- DELETE FORM -->
            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Are you sure you want to delete this user?');">
                <input type="hidden" name="id" value="<?= $row['r_id']; ?>">
                <button type="submit" name="delete" class="btn btn-delete">
                    Delete
                </button>
            </form>
                </td>
        </tr>
        <?php endwhile; ?>

    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>

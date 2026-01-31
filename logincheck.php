<?php
session_start();
include("connection.php");

/* Check if form submitted properly */
if (!isset($_POST['uname']) || !isset($_POST['password'])) {
    header("Location: login.php");
    exit();
}

$uname = trim($_POST['uname']);
$pwd   = trim($_POST['password']);

/* Prepare SQL */
$query = "SELECT r_id, u_name, role FROM registration WHERE u_name=? AND password=?";
$stmt  = $con->prepare($query);
$stmt->bind_param("ss", $uname, $pwd);
$stmt->execute();
$result = $stmt->get_result();

/* Check login */
if ($result->num_rows === 1) {

    $row = $result->fetch_assoc();   // ✅ FETCH ROW

    /* Set session variables */
    $_SESSION['uid']  = $row['r_id']; 
    $_SESSION['user'] = $row['u_name'];
    $_SESSION['role'] = $row['role'];

    header("Location: eghome.php?loged=yes");
    exit();

} else {
    header("Location: login.php?loged=no");
    exit();
}
?>

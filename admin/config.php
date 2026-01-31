<?php
$host = "localhost";
$user = "root";   // your MySQL user
$pass = "";       // your MySQL password
$db   = "project"; // your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

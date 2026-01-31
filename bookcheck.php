   <?php
   session_start();
   include("connection.php");

   if (!isset($_SESSION['user'])) {
      header("Location: login.php?please=yes");
      exit();
   }

   $name     = $_POST['name'];
   $age      = $_POST['age'];
   $phone    = $_POST['phone'];
   $email    = $_POST['email'];
   $vehicle  = $_POST['v_id'];
   $p_date   = $_POST['pickup_date'];
   $duration = $_POST['days'];
   $total    = $_POST['total'];
   $status   = "Booked";

   /* Prepared statement */
   $stmt = $con->prepare(
   "INSERT INTO booking
   (name, age, p_no, email, vehicle, p_date, duration, total, status)
   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
   );

   $stmt->bind_param(
   "sissssids",
   $name,
   $age,
   $phone,
   $email,
   $vehicle,
   $p_date,
   $duration,
   $total,
   $status
   );

   if ($stmt->execute()) {
      header("Location: payment.php?inserted=yes&amount=$total");
   } else {
      header("Location: booking.php?inserted=no");
   }
   exit();
   ?>

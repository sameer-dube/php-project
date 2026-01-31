<?php
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $card_number = $_POST['card_number'];
    $expiry_date = $_POST['expiry_date'];
    $cvv         = $_POST['cvv'];
    $amount      = $_POST['amount'];

    // ⚠️ For project purpose only – don’t store real card details in DB
    $query = "INSERT INTO payment(card_no, expiry, cvv, amount) 
              VALUES('$card_number','$expiry_date','$cvv','$amount')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('✅ Payment Successful! Your booking is confirmed.'); 
              window.location.href='eghome.php';</script>";
    } else {
        echo "<script>alert('❌ Payment Failed! Please try again.'); 
              window.location.href='payment.php';</script>";
    }
}
?>

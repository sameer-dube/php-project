<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental Payment</title>
    <link rel="stylesheet" href="egstyle2.css">
</head>
<body class="body">
<?php
include("connection.php");

// Booking status alert
if(isset($_REQUEST['inserted'])) {
    $a = $_REQUEST['inserted'];
    if($a == 'yes'){
        echo "<script>alert('Booking successful! Please proceed to payment.');</script>";
    } else {
    }
}

// Get booking amount safely
$amount = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : 0;
?>

<div class="container">
    <header>
        <nav class="navbar">
            <div class="logo">Book Your Ride</div>
            <ul class="nav-links">
                <li><a href="eghome.php">Home</a></li>
                <li><a href="vehicle.php">Vehicles</a></li>
                <li><a href="booking.php">Book Now</a></li>
            </ul>
        </nav>
    </header>
</div>

<div class="form-container">
    <h1>Payment Information</h1>

    <form method="post" action="paycheck.php">
        <div class="form-group">
            <label for="card_number">Card Number</label>
            <input type="text" id="card_number" name="card_number" 
                   pattern="\d{16}" maxlength="16" 
                   placeholder="Enter 16-digit card number" required>
        </div>

        <div class="form-group">
            <label for="expiry_date">Expiry Date (MM/YY)</label>
            <input type="date" id="expiry_date" name="expiry_date" 
                   pattern="(0[1-9]|1[0-2])\/\d{2}" 
                   placeholder="MM/YY" required>
        </div>

        <div class="form-group">
            <label for="cvv">CVV</label>
            <input type="password" id="cvv" name="cvv" 
                   pattern="\d{3}" maxlength="3" 
                   placeholder="3-digit CVV" required>
        </div>

        <div class="form-group">
            <label for="amount">Total Amount</label>
            <input type="number" id="amount" name="amount" 
                   value="<?php echo htmlspecialchars($amount); ?>" readonly>
        </div>

        <button type="submit" class="btn-submit">Confirm and Pay</button>
    </form>
</div>

</body>
</html>

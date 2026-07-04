<?php
$route = $_GET['route'] ?? 'Route Not Available';
$bus   = $_GET['bus'] ?? 'Bus Not Available';
$seat  = $_GET['seat'] ?? 'Not Selected';
$date  = $_GET['date'] ?? 'Not Available';
$fare  = $_GET['fare'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$gender = $_POST['gender'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment</title>

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#f4f6fb;
    padding:40px;
}

.box{
    max-width:500px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#1e293b;
}

p{
    font-size:16px;
    margin:10px 0;
    color:#334155;
}

.summary{
    background:#f8fafc;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

button{
    width:100%;
    padding:12px;
    background:#ef4444;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#dc2626;
}

.method{
    margin:15px 0;
}

label{
    display:block;
    margin:8px 0;
}
</style>

</head>

<body>

<div class="box">

<h2>💳 Payment Page</h2>

<div class="summary">

<p><b>Route:</b> <?php echo $route; ?></p>
<p><b>Bus:</b> <?php echo $bus; ?></p>
<p><b>Seat:</b> <?php echo $seat; ?></p>
<p><b>Date:</b> <?php echo $date; ?></p>
<p><b>Fare:</b> Rs. <?php echo $fare; ?></p>
<div class="qr-section">
            <img src="images/qr.png" alt="QR Code" class="qr-image">
            <p><b>Scan to Pay</b></p>
        </div>
</div>

<div class="method">

<h3>Select Payment Method</h3>

<label><input type="radio" name="pay"> eSewa</label>
<label><input type="radio" name="pay"> Khalti</label>
<label><input type="radio" name="pay"> Cash</label>

</div>

<button onclick="goToTicket()">Proceed To Payment</button>

</div>

<script>
function goToTicket(){
    alert("Payment Successful!");
    window.location.href =
"save_booking.php?fullname=<?php echo urlencode($fullname); ?>" +
"&phone=<?php echo urlencode($phone); ?>" +
"&email=<?php echo urlencode($email); ?>" +
"&gender=<?php echo urlencode($gender); ?>" +
"&route=<?php echo urlencode($route); ?>" +
"&bus=<?php echo urlencode($bus); ?>" +
"&seat=<?php echo urlencode($seat); ?>" +
"&date=<?php echo urlencode($date); ?>" +
"&fare=<?php echo urlencode($fare); ?>";
}
</script>
</body>
</html>
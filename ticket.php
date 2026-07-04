<?php
include "db.php";

$sql = "SELECT * FROM bookings ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bus Ticket</title>

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#f4f6fb;
    padding:40px;
}

.ticket{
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

p b{
    color:#0f172a;
}

.btn{
    margin-top:20px;
    width:100%;
    padding:12px;
    border:none;
    background:#ef4444;
    color:white;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#dc2626;
}

.id{
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
    color:green;
}
</style>

</head>

<body>

<div class="ticket">

<h2>🎫 Bus Ticket</h2>

<div class="id">
Booking ID: BSN<?php echo rand(1000,9999); ?>
</div>

<p><b>Name:</b> <?php echo $row['fullname']; ?></p>
<p><b>Phone:</b> <?php echo $row['phone']; ?></p>
<p><b>Email:</b> <?php echo $row['email']; ?></p>
<p><b>Gender:</b> <?php echo $row['gender']; ?></p>

<hr>

<p><b>Route:</b> <?php echo $row['route']; ?></p>
<p><b>Bus:</b> <?php echo $row['bus']; ?></p>
<p><b>Seat:</b> <?php echo $row['seat']; ?></p>
<p><b>Date:</b> <?php echo $row['travel_date']; ?></p>
<p><b>Fare:</b> Rs. <?php echo $row['fare']; ?></p>

<button class="btn" onclick="window.print()">Print Ticket</button>

</div>

</body>
</html>
<?php
include "db.php";
session_start();

$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Tickets | BusSewa Nepal</title>

<style>

body{
background:#f4f6fb;
font-family:Poppins,sans-serif;
padding:30px;
}

h1{
text-align:center;
margin-bottom:30px;
}

.ticket{
background:white;
padding:25px;
margin-bottom:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

</style>

</head>
<body>

<h1>🎫 My Tickets</h1>
<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="ticket">

<p><b>Name:</b> <?php echo htmlspecialchars($row['fullname']); ?></p>

<p><b>Phone:</b> <?php echo htmlspecialchars($row['phone']); ?></p>

<p><b>Email:</b> <?php echo htmlspecialchars($row['email']); ?></p>

<p><b>Gender:</b> <?php echo htmlspecialchars($row['gender']); ?></p>
<p><b>Route:</b> <?php echo $row['route']; ?></p>

<p><b>Bus:</b> <?php echo $row['bus']; ?></p>

<p><b>Seat:</b> <?php echo $row['seat']; ?></p>

<p><b>Date:</b> <?php echo $row['travel_date']; ?></p>

<p><b>Fare:</b> Rs. <?php echo $row['fare']; ?></p>

</div>

<?php } ?>
</body>
</html>
<?php
include "db.php";

$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>

body{
font-family:Poppins,sans-serif;
background:#f4f6fb;
padding:40px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:15px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#ef4444;
color:white;
}

h2{
text-align:center;
margin-bottom:20px;
}

</style>

</head>

<body>

<h2>My Bookings</h2>

<table>

<tr>
<th>Name</th>
<th>Route</th>
<th>Bus</th>
<th>Seat</th>
<th>Date</th>
<th>Fare</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['route']; ?></td>
<td><?php echo $row['bus']; ?></td>
<td><?php echo $row['seat']; ?></td>
<td><?php echo $row['travel_date']; ?></td>
<td>Rs. <?php echo $row['fare']; ?></td>

</tr>

<?php
}
?>

</table>

</body>
</html>
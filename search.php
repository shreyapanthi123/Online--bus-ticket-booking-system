<?php
$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$from = ucfirst(strtolower(trim($from)));
$to = ucfirst(strtolower(trim($to)));
$date = $_POST['date'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Buses</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    background:#f4f6fb;
    padding:40px;
}

h1{
    text-align:center;
    color:#1e293b;
    margin-bottom:40px;
}

.bus-card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
    margin-bottom:25px;
}

.bus-card h2{
    color:#1e293b;
    margin-bottom:15px;
}

.bus-card p{
    margin-bottom:10px;
}

button{
    background:#ef4444;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
}

button:hover{
    background:#dc2626;
}

</style>
</head>
<body>

<h1>Available Buses</h1>

<?php

if($from=="Butwal" && $to=="Kathmandu"){
?>

<div class="bus-card">
<h2>🚌 Shree Airlines Deluxe</h2>
<p>Departure Time : 7:00 AM</p>
<p>Bus Type : AC Deluxe</p>
<p>Fare : Rs. 1800</p>
<a href="seatselection.php?bus=Shree Airlines Deluxe&route=Butwal-Kathmandu&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<div class="bus-card">
<h2>🚌 Lotus Deluxe</h2>
<p>Departure Time : 8:00 AM</p>
<p>Bus Type : Sofa Seater</p>
<p>Fare : Rs. 1800</p>
<a href="seatselection.php?bus=Lotus Deluxe&route=Butwal-Kathmandu&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

elseif($from=="Kathmandu" && $to=="Butwal"){
?>

<div class="bus-card">
<h2>🚌 Lumbini Deluxe</h2>
<p>Departure Time : 6:30 AM</p>
<p>Bus Type : AC Deluxe</p>
<p>Fare : Rs. 1800</p>
<a href="seatselection.php?bus=Lumbini Deluxe&route=Kathmandu-Butwal&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

elseif($from=="Butwal" && $to=="Pokhara"){
?>

<div class="bus-card">
<h2>🚌 Mountain Deluxe</h2>
<p>Departure Time : 9:00 AM</p>
<p>Bus Type : Tourist Bus</p>
<p>Fare : Rs. 1200</p>
<a href="seatselection.php?bus=Mountain Deluxe&route=Butwal-Pokhara&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

elseif($from=="Butwal" && $to=="Chitwan"){
?>

<div class="bus-card">
<h2>🚌 Buddha Express</h2>
<p>Departure Time : 10:00 AM</p>
<p>Bus Type : AC Deluxe</p>
<p>Fare : Rs. 1000</p>
<a href="seatselection.php?bus=Buddha Express&route=Butwal-Chitwan&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

elseif($from=="Butwal" && $to=="Nepalgunj"){
?>

<div class="bus-card">
<h2>🚌 Karnali Deluxe</h2>
<p>Departure Time : 7:30 AM</p>
<p>Bus Type : Deluxe</p>
<p>Fare : Rs. 1400</p>
<a href="seatselection.php?bus=Karnali Deluxe&route=Butwal-Nepalgunj&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

elseif($from=="Butwal" && $to=="Mustang"){
?>

<div class="bus-card">
<h2>🚌 Mustang Tourist Bus</h2>
<p>Departure Time : 6:00 AM</p>
<p>Bus Type : Tourist Deluxe</p>
<p>Fare : Rs. 2500</p>
<a href="seatselection.php?bus=Mustang Tourist Bus&route=Butwal-Mustang&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

elseif($from=="Butwal" && $to=="Arghakhanchi"){
?>

<div class="bus-card">
<h2>🚌 Arghakhanchi Express</h2>
<p>Departure Time : 8:30 AM</p>
<p>Bus Type : Deluxe</p>
<p>Fare : Rs. 700</p>
<a href="seatselection.php?bus=Arghakhanchi Express&route=Butwal-Arghakhanchi&date=<?php echo $date; ?>">
<button>Select Bus</button>
</a>
</div>

<?php
}

else{

echo "<h2 align='center'>Sorry! No buses are currently available for this route.</h2>";

}

?>

</body>
</html>
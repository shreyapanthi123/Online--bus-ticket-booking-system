<?php

$bus = $_GET['bus'] ?? '';
$route = $_GET['route'] ?? '';
$date = $_GET['date'] ?? '';
$fare = $_GET['fare'] ?? '';
$busno = $_GET['busno'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seat Selection | BusSewa Nepal</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    text-align:center;
}

h1{
    color:#0f172a;
}

.driver{
    width:120px;
    margin:20px auto;
    padding:10px;
    background:#333;
    color:white;
    border-radius:10px;
}

.seat-container{
    display:grid;
    grid-template-columns:repeat(4,60px);
    gap:15px;
    justify-content:center;
    margin-top:30px;
}

.seat{
    width:60px;
    height:60px;
    background:green;
    color:white;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
}

.seat.selected{
    background:blue;
}

.info{
    margin-top:30px;
    font-size:20px;
}

button{
    margin-top:20px;
    padding:15px 30px;
    border:none;
    background:red;
    color:white;
    border-radius:10px;
    cursor:pointer;
}
</style>
</head>
<body>

<h1>Select Your Seat</h1>
<div style="margin:20px 0;">
    <label><b>Travel Date</b></label><br><br>
    <input type="date" id="travelDate"
           min="<?php echo date('Y-m-d'); ?>"
           required
           style="padding:10px; border:1px solid #ccc; border-radius:8px; width:250px;">
</div>

<div class="driver">
🧑‍✈️ Driver
</div>

<div class="seat-container">

<div class="seat">1</div>
<div class="seat">2</div>
<div class="seat">3</div>
<div class="seat">4</div>

<div class="seat">5</div>
<div class="seat">6</div>
<div class="seat">7</div>
<div class="seat">8</div>

<div class="seat">9</div>
<div class="seat">10</div>
<div class="seat">11</div>
<div class="seat">12</div>

<div class="seat">13</div>
<div class="seat">14</div>
<div class="seat">15</div>
<div class="seat">16</div>

</div>

<div class="info">
Selected Seats: <span id="count">0</span>
</div>
<button id="continueBtn" type="button">
Continue
</button>
<script>

const seats = document.querySelectorAll(".seat");
const count = document.getElementById("count");

seats.forEach(seat => {

    seat.addEventListener("click", function(){

        this.classList.toggle("selected");

        let selectedSeats = document.querySelectorAll(".seat.selected");


        count.innerText = selectedSeats.length;

    });

});

document.getElementById("continueBtn").addEventListener("click", function(){

    let selectedSeats = document.querySelectorAll(".seat.selected");
    let travelDate = document.getElementById("travelDate").value;

if(travelDate==""){
    alert("Please select travel date!");
    return;
}

    if(selectedSeats.length == 0){

        alert("Please select at least one seat!");
        return;

    }

    let seatNumbers = [];

    selectedSeats.forEach(seat => {
        seatNumbers.push(seat.innerText);
    });

    window.location.href =
"passengerdetails.php?bus=<?php echo urlencode($bus); ?>" +
"&busno=<?php echo urlencode($busno); ?>" +
"&route=<?php echo urlencode($route); ?>" +
"&date=" + encodeURIComponent(travelDate) +
"&fare=<?php echo urlencode($fare); ?>" +
"&seat=" + seatNumbers.join(",");
});

</script>
</body>
</html>








    


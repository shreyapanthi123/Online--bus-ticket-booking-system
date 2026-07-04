<?php
$route = $_GET['route'] ?? '';
$fare = $_GET['fare'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Operators | BusSewa Nepal</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f6fb;
}

/* Navbar */

nav{
    width:100%;
    background:#0f172a;
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    color:white;
    font-size:28px;
    font-weight:700;
}

nav ul{
    display:flex;
    list-style:none;
    gap:35px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    transition:.3s;
}

nav ul li a:hover{
    color:#ef4444;
}

.login-btn{
    border:none;
    background:#ef4444;
    color:white;
    padding:12px 28px;
    border-radius:30px;
    cursor:pointer;
    font-size:15px;
}

.login-btn:hover{
    background:#dc2626;
}

/* Header */

.header{
    text-align:center;
    padding:70px 20px;
}

.header h1{
    font-size:50px;
    color:#1e293b;
}

.header p{
    margin-top:15px;
    color:gray;
}

/* Search Box */

.search-box{
    width:90%;
    max-width:500px;
    margin:auto;
    margin-bottom:50px;
}

.search-box input{
    width:100%;
    padding:18px;
    border:none;
    outline:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

/* Operator Cards */

.container{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
    padding-bottom:80px;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
    transition:.4s;
}

.card:hover{
    transform:translateY(-10px);
}

.card h2{
    color:#1e293b;
    margin-bottom:15px;
}

.card p{
    color:gray;
    margin-bottom:10px;
}

.rating{
    color:gold;
    margin:15px 0;
}

.card button{
    width:100%;
    border:none;
    padding:15px;
    background:#ef4444;
    color:white;
    border-radius:12px;
    cursor:pointer;
    font-size:16px;
}

.card button:hover{
    background:#dc2626;
}

/* Footer */

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:25px;
}

@media(max-width:768px){

nav{
    flex-direction:column;
    gap:20px;
}

nav ul{
    flex-wrap:wrap;
    justify-content:center;
}

.header h1{
    font-size:35px;
}

}

</style>
</head>
<body>

<nav>

<div class="logo">
🚌 BusSewa Nepal
</div>

<ul>
<li><a href="index.html">Home</a></li>
<li><a href="routes.html">Routes</a></li>
<li><a href="operators.html">Operators</a></li>
<li><a href="offers.html">Offers</a></li>
<li><a href="about.html">About</a></li>
<li><a href="contact.html">Contact</a></li>
<li><a href="payment.html">Payment</a></li>
</ul>

<button class="login-btn">
Login
</button>

</nav>

<section class="header">

<h1>Bus Operators</h1>

<p>Choose Your Preferred Bus Operator</p>

</section>

<div class="search-box">

<input type="text" id="searchInput"
placeholder="Search operator...">

</div>

<div class="container">

<?php if($route=="Butwal-Kathmandu"){ ?>
<div class="card">
<h2>Shree Airlines Deluxe</h2>
<p>Route : Butwal → Kathmandu</p>
<p>Bus Type : AC Deluxe</p>
<p>Bus Number :BA 1234</p>
<div class="rating">★★★★★</div>

<button onclick="window.location.href='seatselection.php?bus=Shree Airlines Deluxe&busno=BA1234&route=Butwal-Kathmandu&fare=1800'">
View Buses
</button>
</div>
<?php } ?>

<?php if($route=="Butwal-Kathmandu"){ ?>
<div class="card">
<h2>Lotus Deluxe</h2>
<p>Route : Butwal → Kathmandu</p>
<p>Bus Type : Sofa Seater</p>
<p>Bus Number : BA 5678</p>
<div class="rating">★★★★★</div>

<button onclick="window.location.href='seatselection.php?bus=Lotus Deluxe&busno=BA5678&route=Butwal-Kathmandu&fare=1800'">
View Buses
</button>
</div>
<?php } ?>

<?php if($route=="Kathmandu-Butwal"){ ?>
<div class="card">
<h2>Lumbini Deluxe</h2>
<p>Route : Kathmandu → Butwal</p>
<p>Bus Type : AC Deluxe</p>
<p>Bus Number : BA 9101</p>
<div class="rating">★★★★☆</div>

<button onclick="window.location.href='seatselection.php?bus=Lumbini Deluxe&busno=BA9101&route=Kathmandu-Butwal&fare=1800'">
View Buses
</button>
</div>
<?php } ?>

<?php if($route=="Butwal-Pokhara"){ ?>
<div class="card">
<h2>Mountain Deluxe</h2>
<p>Route : Butwal → Pokhara</p>
<p>Bus Type : Tourist Bus</p>
<p> Bus Number : BA 1122</p>
<div class="rating">★★★★★</div>

<button onclick="window.location.href='seatselection.php?bus=Mountain Deluxe&busno=BA1122&route=Butwal-Pokhara&fare=1200'">
View Buses
</button>
</div>
<?php } ?>

<?php if($route=="Butwal-Chitwan"){ ?>
<div class="card">
<h2>Buddha Express</h2>
<p>Route : Butwal → Chitwan</p>
<p>Bus Type : AC Deluxe</p>
<p> Bus Number : BA 3344</p>
<div class="rating">★★★★☆</div>

<button onclick="window.location.href='seatselection.php?bus=Buddha Express&busno=BA3344&route=Butwal-Chitwan&fare=1000'">
View Buses
</button>
</div>
<?php } ?>


<?php if($route=="Butwal-Nepalgunj"){ ?>
<div class="card">
<h2>Karnali Deluxe</h2>
<p>Route : Butwal → Nepalgunj</p>
<p>Bus Type : Deluxe</p>
<p> Bus Number : BA 5566</p>
<div class="rating">★★★★★</div>

<button onclick="window.location.href='seatselection.php?bus=Karnali Deluxe&busno=BA5566&route=Butwal-Nepalgunj&fare=1400'">
View Buses
</button>
</div>
<?php } ?>

<?php if($route=="Butwal-Mustang"){ ?>
<div class="card">
<h2>Mustang Tourist Bus</h2>
<p>Route : Butwal → Mustang</p>
<p>Bus Type : Tourist Deluxe</p>
<p> Bus Number : BA 7788</P>
<div class="rating">★★★★★</div>

<button onclick="window.location.href='seatselection.php?bus=Mustang Tourist Bus&busno=BA7788&route=Butwal-Mustang&fare=2500'">
View Buses
</button>
</div>
<?php } ?>

<?php if($route=="Butwal-Arghakhanchi"){ ?>
<div class="card">
<h2>Arghakhanchi Express</h2>
<p>Route : Butwal → Arghakhanchi</p>
<p>Bus Type : Deluxe</p>
<p> Bus Number : BA 9900</p>
<div class="rating">★★★★☆</div>

<button onclick="window.location.href='seatselection.php?bus=Arghakhanchi Express&busno=BA9900&route=Butwal-Arghakhanchi&fare=700'">
View Buses
</button>
</div>
<?php } ?>
</div>

<footer>

© 2026 BusSewa Nepal | All Rights Reserved

</footer>

<script>

const searchInput=document.getElementById("searchInput");

searchInput.addEventListener("keyup",()=>{

let filter=searchInput.value.toLowerCase();

let cards=document.querySelectorAll(".card");

cards.forEach(card=>{

if(card.textContent.toLowerCase().includes(filter)){
card.style.display="block";
}
else{
card.style.display="none";
}

});

});

</script>

</body>
</html>


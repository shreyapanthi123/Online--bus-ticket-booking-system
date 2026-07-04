<?php
$bus = $_GET['bus'] ?? '';
$busno = $_GET['busno'] ?? '';
$route = $_GET['route'] ?? '';
$date = $_GET['date'] ?? '';
$seat = $_GET['seat'] ?? '';
$fare = $_GET['fare'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Passenger Details | BusSewa Nepal</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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



nav{
    background:#0f172a;
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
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
}

nav ul li a:hover{
    color:#ef4444;
}

/* Form */

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:70px 20px;
}

.form-box{
    background:white;
    width:100%;
    max-width:600px;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.form-box h1{
    text-align:center;
    color:#1e293b;
    margin-bottom:30px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:500;
}

.input-group input,
.input-group select{
    width:100%;
    padding:15px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
}

.next-btn{
    width:100%;
    padding:15px;
    background:#ef4444;
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}

.next-btn:hover{
    background:#dc2626;
}

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:25px;
    margin-top:50px;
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
</ul>

</nav>

<div class="container">

<div class="form-box">

<h1>Passenger Details</h1>

<form method="POST"
action="payment.php?bus=<?php echo $bus; ?>&route=<?php echo $route; ?>&seat=<?php echo $seat; ?>&date=<?php echo $date; ?>&fare=1800">

<div class="input-group">
<label>Full Name</label>
<input type="text" name="fullname" required>
</div>

<div class="input-group">
<label>Phone Number</label>
<input type="tel" name="phone" required>
</div>

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Gender</label>
<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<button type="submit" class="next-btn">
Continue
</button>

</form>
</div>

</div>

<footer>
© 2026 BusSewa Nepal | All Rights Reserved
</footer>




</body>
</html>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | BusSewa Nepal</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins,sans-serif;
}

body{
background:#f4f6fb;
}

nav{
background:#0f172a;
color:white;
padding:20px 8%;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:28px;
font-weight:bold;
}

.container{
padding:50px;
text-align:center;
}

.container h1{
color:#1e293b;
margin-bottom:10px;
}

.container p{
color:gray;
margin-bottom:40px;
}

.card-container{
display:flex;
justify-content:center;
gap:30px;
flex-wrap:wrap;
}

.card{
background:white;
width:250px;
padding:30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.card h2{
margin-bottom:15px;
color:#0f172a;
}

.card p{
margin-bottom:20px;
}

.card a{
text-decoration:none;
}

.card button{
padding:12px 25px;
background:#ef4444;
border:none;
color:white;
border-radius:10px;
cursor:pointer;
}

.card button:hover{
background:#dc2626;
}

</style>
</head>
<body>

<nav>

<div class="logo">
🚌 BusSewa Nepal
</div>

</nav>

<div class="container">

<h1>Welcome to Dashboard 👋</h1>

<p>Select an option below</p>

<div class="card-container">

<div class="card">
<h2>🚌 Search Bus</h2>
<p>Search available buses and book tickets.</p>
<a href="index.html">
<button>Open</button>
</a>
</div>

<div class="card">
<h2>🎫 My Tickets</h2>
<p>View your booked tickets.</p>
<a href="my_tickets.php">
<button>Open</button>
</a>
</div>

<div class="card">
<h2>👤 Profile</h2>
<p>Manage your profile information.</p>
<a href="profile.php">
<button>Open</button>
</a>
</div>

<div class="card">
<h2>🚪 Logout</h2>
<p>Logout from your account.</p>
<a href="logout.php">
<button>Logout</button>
</a>
</div>

</div>

</div>

</body>
</html>
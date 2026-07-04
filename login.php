<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if ($row['password'] == $password) {

            echo "<script>
            alert('Login Successful!');
            window.location='dashboard.php';
            </script>";
            exit();


        } else {

            echo "<script>
            alert('Wrong Password!');
            </script>";

        }

    } else {

        echo "<script>
        alert('Email Not Found!');
        </script>";


    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | BusSewa Nepal</title>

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

/* Navbar */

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

.login-btn{
    background:#ef4444;
    color:white;
    border:none;
    padding:12px 28px;
    border-radius:30px;
}

/* Login Form */

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:80vh;
}

.login-box{
    background:white;
    width:400px;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.login-box h1{
    text-align:center;
    margin-bottom:30px;
    color:#1e293b;
}

.input-box{
    margin-bottom:20px;
}

.input-box input{
    width:100%;
    padding:15px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
}

.submit-btn{
    width:100%;
    padding:15px;
    background:#ef4444;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.submit-btn:hover{
    background:#dc2626;
}

.bottom-text{
    margin-top:20px;
    text-align:center;
}

.bottom-text a{
    color:#ef4444;
    text-decoration:none;
}

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:25px;
}

</style>
</head>
<body>

<nav>

<div class="logo">
🚌 BusSewa Nepal
</div>

<ul>
<li><a href="seatselection.html">Select seats</a></li>
<li><a href="routes.html">Routes</a></li>
<li><a href="operators.html">Operators</a></li>
<li><a href="offers.html">Offers</a></li>
<li><a href="about.html">About</a></li>
<li><a href="contact.html">Contact</a></li>
<li><a href="ticket.php">Ticket</a></li>
</ul>

<button class="login-btn">
Login
</button>

</nav>

<div class="container">

<div class="login-box">

<h1>Login</h1>

<form method="post">

<div class="input-box">
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-box">
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" class="submit-btn">
Login
</button>

</form>

<div class="bottom-text">
Don't have an account?
<a href="register.php">Register</a>
</div>

</div>

</div>

<footer>
© 2026 BusSewa Nepal | All Rights Reserved
</footer>


</body>
</html>
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password != $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {

        $sql = "INSERT INTO users(name, email, phone, password)
                VALUES('$name', '$email', '$phone', '$password')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration Successful!');</script>";
        } else {
            die("Error: " . mysqli_error($conn));
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | BusSewa Nepal</title>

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
    cursor:pointer;
}

/* Register Box */

.container{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:80px 20px;
}

.register-box{
    background:white;
    width:100%;
    max-width:500px;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.register-box h1{
    text-align:center;
    color:#1e293b;
    margin-bottom:30px;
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

.register-btn{
    width:100%;
    padding:15px;
    border:none;
    background:#ef4444;
    color:white;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.register-btn:hover{
    background:#dc2626;
}

.bottom-text{
    text-align:center;
    margin-top:20px;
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

@media(max-width:768px){

nav{
    flex-direction:column;
    gap:20px;
}

nav ul{
    flex-wrap:wrap;
    justify-content:center;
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
</ul>

<button class="login-btn">Login</button>

</nav>

<div class="container">

<div class="register-box">

<h1>Create Account</h1>

<form method="post">

<div class="input-box">
<input type="text" name="name" placeholder="Full Name" required>
</div>

<div class="input-box">
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-box">
<input type="text" name="phone" placeholder="Phone Number" required>
</div>

<div class="input-box">
<input type="password" id="password" name="password" placeholder="Password" required>
</div>

<div class="input-box">
<input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm Password" required>
</div>

<button type="submit" class="register-btn">
Register
</button>

</form>

<div class="bottom-text">
Already have an account?
<a href="login.html">Login</a>
</div>

</div>

</div>

<footer>
© 2026 BusSewa Nepal | All Rights Reserved
</footer>
</body>
</html>
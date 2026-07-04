<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile | BusSewa Nepal</title>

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

.container{
    width:500px;
    margin:80px auto;
}

.profile-box{
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

h1{
    text-align:center;
    margin-bottom:30px;
    color:#0f172a;
}

.info{
    margin-bottom:20px;
    font-size:18px;
}

button{
    width:100%;
    padding:15px;
    background:#ef4444;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#dc2626;
}

</style>
</head>
<body>

<div class="container">

<div class="profile-box">

<h1>👤 My Profile</h1>

<div class="info">
<strong>Name:</strong> User
</div>

<div class="info">
<strong>Email:</strong> user@gmail.com
</div>

<div class="info">
<strong>Phone:</strong> 98XXXXXXXX
</div>

<a href="dashboard.php">
<button>
Back To Dashboard
</button>
</a>

</div>

</div>

</body>
</html>
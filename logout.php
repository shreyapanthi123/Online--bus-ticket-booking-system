<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout | BusSewa Nepal</title>

<style>

body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#f4f6fb;
font-family:Poppins,sans-serif;
}

.box{
background:white;
padding:40px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
text-align:center;
}

h1{
color:#ef4444;
}

</style>

<script>
setTimeout(function(){
window.location.href="login.php";
},2000);
</script>

</head>
<body>

<div class="box">
<h1>🚪 Logging Out...</h1>
<p>You will be redirected to Login Page.</p>
</div>

</body>
</html>
<?php
include "db.php";

$fullname = $_GET['fullname'];
$phone = $_GET['phone'];
$email = $_GET['email'];
$gender = $_GET['gender'];

$route = $_GET['route'];
$bus = $_GET['bus'];
$seat = $_GET['seat'];
$date = $_GET['date'];
$fare = $_GET['fare'];

$sql = "INSERT INTO bookings(fullname, phone, email, gender, route, bus, seat, travel_date, fare)
VALUES('$fullname','$phone','$email','$gender','$route','$bus','$seat','$date','$fare')";

if(mysqli_query($conn,$sql)){

    header("Location: ticket.php");
    exit();

}else{
    echo "Error: " . mysqli_error($conn);
}
?>
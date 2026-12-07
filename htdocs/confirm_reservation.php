<?php
include("database/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$date = $_POST['reservation_date'];
$time = $_POST['reservation_time'];
$guests = $_POST['guests'];

$sql = "INSERT INTO reservations (user_id, reservation_date, reservation_time, guests, status)
VALUES ('$user_id', '$date', '$time', '$guests', 'Pending')";

if(mysqli_query($conn, $sql)){
    echo "<script>
    alert('Reservation confirmed successfully');
    window.location='index.php';
    </script>";
}else{
    echo "Error: ".mysqli_error($conn);
}
?>
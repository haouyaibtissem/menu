<?php
require_once __DIR__ . "/admin/auth.php";

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    mysqli_query($conn, "DELETE FROM reservations WHERE id='$id'");

    header("Location: admin/reservation.php");
    exit();
}
?>
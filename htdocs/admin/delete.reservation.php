<?php
require_once __DIR__ . "/auth.php";

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    $sql = "DELETE FROM reservations WHERE id = $id";

    if(mysqli_query($conn, $sql)){
        header("Location: reservation.php");
        exit();
    }else{
        echo "Error: " . mysqli_error($conn);
    }

}else{
    header("Location: reservation.php");
    exit();
}
?>
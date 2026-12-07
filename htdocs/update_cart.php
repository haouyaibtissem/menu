<?php
include("database/config.php");
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
if(isset($_GET['id']) && isset($_GET['action'])){
    $cart_id = $_GET['id'];
    $action = $_GET['action'];
    $result = mysqli_query($conn,
    "SELECT quantity FROM cart WHERE id='$cart_id'");
    $row = mysqli_fetch_assoc($result);
    $quantity = $row['quantity'];
    if($action == "plus"){
        $quantity++;
    }
    elseif($action == "minus"){
        if($quantity > 1){
            $quantity--;
        }
    }
    mysqli_query($conn,
    "UPDATE cart
     SET quantity='$quantity'
     WHERE id='$cart_id'");
}
header("Location: cart.php");
exit();
?>
<?php
require_once __DIR__ . "/auth.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $delete_details = mysqli_query($conn,
    "DELETE FROM order_details 
     WHERE order_id='$id'");
    $delete_order = mysqli_query($conn,
    "DELETE FROM orders 
     WHERE id='$id'");
    if($delete_order){
        header("Location: orders.php");
        exit();
    }else{
        echo "Error : ".mysqli_error($conn);
    }
}
else{
    header("Location: orders.php");
    exit();
}
?>
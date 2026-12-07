<?php
include("database/config.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
if (!isset($_GET['id'])) {
    die("Product ID not found.");
}
$product_id = intval($_GET['id']);
$checkProduct = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
if (mysqli_num_rows($checkProduct) == 0) {
    die("Product does not exist.");
}
$checkCart = mysqli_query($conn,
"SELECT * FROM cart
 WHERE user_id='$user_id'
 AND product_id='$product_id'");
if (mysqli_num_rows($checkCart) > 0) {
    $update = mysqli_query($conn,
    "UPDATE cart
     SET quantity = quantity + 1
     WHERE user_id='$user_id'
     AND product_id='$product_id'");
    if (!$update) {
        die("Update Error: " . mysqli_error($conn));
    }
} else {
    $insert = mysqli_query($conn,
    "INSERT INTO cart(user_id, product_id, quantity)
     VALUES('$user_id','$product_id','1')");
    if (!$insert) {
        die("Insert Error: " . mysqli_error($conn));
    }
}
header("Location: cart.php");
exit();
?>
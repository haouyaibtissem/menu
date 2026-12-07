<?php


require_once __DIR__ . "/auth.php";





if(isset($_GET['id'])){


$id = $_GET['id'];


mysqli_query($conn,

"DELETE FROM users WHERE id='$id'");


}



header("Location: user.php");

exit();


?>
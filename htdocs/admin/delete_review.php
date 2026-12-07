<?php

require_once __DIR__ . "/auth.php";


if(isset($_GET['id'])){


    $id = $_GET['id'];


    $sql = "DELETE FROM reviews WHERE id='$id'";


    mysqli_query($conn,$sql);


}


header("Location: reviews.php");

exit();


?>
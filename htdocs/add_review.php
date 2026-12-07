<?php
include("database/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['rating']) && isset($_POST['comment'])){

    $user_id = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO reviews (user_id, rating, comment)
            VALUES ('$user_id', '$rating', '$comment')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
        alert('Review submitted successfully');
        window.location='index.php';
        </script>";
    }else{
        echo mysqli_error($conn);
    }
}
?>
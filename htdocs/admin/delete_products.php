<?php

require_once __DIR__ . "/auth.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $result = mysqli_query($conn,"SELECT image FROM products WHERE id='$id'");

    $product = mysqli_fetch_assoc($result);
    if($product && !empty($product['image'])){

        $imagePath = "../images/".$product['image'];

        if(file_exists($imagePath)){
            unlink($imagePath);
        }

    }

    $sql = "DELETE FROM products WHERE id='$id'";

    if(mysqli_query($conn,$sql)){

        header("Location: products.php");
        exit();

    }else{

        echo "Error : ".mysqli_error($conn);

    }

}else{

    header("Location: products.php");
    exit();

}

?>
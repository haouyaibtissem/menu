<?php

include_once __DIR__ . "/includes/header.php";

?><?php

include("database/config.php");
// جلب المنتجات من قاعدة البيانات

$sql = "SELECT products.*, categories.name AS category_name

        FROM products

        LEFT JOIN categories

        ON products.category_id = categories.id

        WHERE products.status='Available'";


$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>

<html lang="en">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Bella Italiano - Menu</title>


<style>


body{

    margin:0;
    font-family:Arial, sans-serif;
    background:#f8f8f8;

}


h1{

    text-align:center;
    margin:40px;
    color:#0d3b2e;
    font-size:40px;

}



.menu-container{

    width:90%;
    margin:auto;

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:30px;

}



.card{

    background:white;

    border-radius:20px;

    padding:20px;

    text-align:center;

    box-shadow:0 5px 15px rgba(0,0,0,0.15);

    transition:.3s;

}



.card:hover{

    transform:translateY(-8px);

}



.card img{

    width:100%;

    height:250px;

    object-fit:cover;

    border-radius:15px;

}



.card h2{

    color:#0d3b2e;

    margin-top:15px;

}



.category{

    color:#b22222;

    font-weight:bold;

}



.ingredients{

    color:#555;

    height:50px;

}



.price{

    font-size:22px;

    font-weight:bold;

    color:#b22222;

    margin:15px;

}



.cart-btn{


    background:#0d3b2e;

    color:white;

    padding:12px 25px;

    border:none;

    border-radius:10px;

    cursor:pointer;

    font-size:16px;

}



.cart-btn:hover{

    background:#b22222;

}



@media(max-width:900px){

.menu-container{

grid-template-columns:repeat(2,1fr);

}

}



@media(max-width:600px){

.menu-container{

grid-template-columns:1fr;

}

}



</style>



<link rel="stylesheet" href="/css/responsive.css">
</head>


<body>



<h1>
Our Italian Menu 🍕
</h1>



<div class="menu-container">



<?php


while($row = mysqli_fetch_assoc($result)){


?>



<div class="card">



<img src="images/<?php echo $row['image']; ?>">



<h2>

<?php echo $row['name']; ?>

</h2>



<p class="category">

<?php echo $row['category_name']; ?>

</p>



<p>

<?php echo $row['description']; ?>

</p>



<p class="ingredients">

<?php echo $row['ingredients']; ?>

</p>



<div class="price">

<?php echo $row['price']; ?>$

</div>



<a href="add_to_cart.php?id=<?php echo $row['id']; ?>">


<button class="cart-btn">

Add To Cart 🛒

</button>


</a>
</div>
<?php
}
?>
</div>
<?php include_once __DIR__ . "/includes/footer.php"; ?>
</body>
</html>
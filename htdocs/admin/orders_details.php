<?php

require_once __DIR__ . "/auth.php";


if(isset($_GET['id'])){

    $order_id = $_GET['id'];


    // معلومات الطلب والزبون
    $order_query = mysqli_query($conn,

    "SELECT orders.*, users.fullname, users.email, users.phone

    FROM orders

    LEFT JOIN users

    ON orders.user_id = users.id

    WHERE orders.id='$order_id'");


    $order = mysqli_fetch_assoc($order_query);



    // المنتجات داخل الطلب
    $products_query = mysqli_query($conn,

    "SELECT order_details.*, products.name, products.image

    FROM order_details

    LEFT JOIN products

    ON order_details.product_id = products.id

    WHERE order_id='$order_id'");

}

else{

    header("Location: orders.php");
    exit();

}

?>


<!DOCTYPE html>

<html lang="en">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Order Details</title>


<style>


body{

font-family:Arial;
background:#f4f4f4;

}


.container{

width:900px;
margin:40px auto;
background:white;
padding:30px;
border-radius:15px;

}


h1,h2{

color:#0d3b2e;

}


.info{

background:#eee;
padding:20px;
border-radius:10px;
margin-bottom:30px;

}


table{

width:100%;
border-collapse:collapse;

}


th{

background:#0d3b2e;
color:white;
padding:15px;

}


td{

padding:15px;
text-align:center;
border-bottom:1px solid #ddd;

}


img{

width:80px;
height:60px;
object-fit:cover;
border-radius:8px;

}


.total{

font-size:22px;
font-weight:bold;
text-align:right;
margin-top:20px;

}


.back{

display:inline-block;
margin-top:20px;
padding:12px 20px;
background:#b22222;
color:white;
text-decoration:none;
border-radius:8px;

}


</style>



<link rel="stylesheet" href="/css/responsive.css">
</head>


<body>


<div class="container">


<h1>Order Details</h1>


<div class="info">


<p>
<b>Customer :</b>
<?php echo $order['fullname']; ?>
</p>


<p>
<b>Email :</b>
<?php echo $order['email']; ?>
</p>


<p>
<b>Phone :</b>
<?php echo $order['phone']; ?>
</p>


<p>
<b>Status :</b>
<?php echo $order['status']; ?>
</p>


<p>
<b>Payment :</b>
<?php echo $order['payment_method']; ?>
</p>


</div>



<h2>Products</h2>


<table>


<tr>

<th>Image</th>

<th>Name</th>

<th>Quantity</th>

<th>Price</th>

<th>Subtotal</th>


</tr>



<?php


while($product=mysqli_fetch_assoc($products_query)){


?>


<tr>


<td>

<img src="../images/<?php echo $product['image']; ?>">

</td>


<td>
<?php echo $product['name']; ?>
</td>


<td>
<?php echo $product['quantity']; ?>
</td>


<td>
£<?php echo $product['price']; ?>
</td>


<td>
£<?php echo $product['subtotal']; ?>
</td>


</tr>


<?php

}

?>


</table>



<div class="total">

Total :
£<?php echo $order['total_price']; ?>

</div>



<a class="back" href="orders.php">

← Back to Orders

</a>


</div>


</body>


</html>
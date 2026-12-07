<?php
require_once __DIR__ . "/auth.php";

$sql = "SELECT products.*, categories.name AS category
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.id";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Products</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

body{
    margin:0;
    background:#f4f4f4;
    font-family:Arial;
}

.container{
    width:95%;
    margin:auto;
    margin-top:40px;
}

h1{
    color:#0d3b2e;
}

.add{
    display:inline-block;
    margin:20px 0;
    padding:12px 20px;
    background:#0d3b2e;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

table th{
    background:#0d3b2e;
    color:white;
    padding:15px;
}

table td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

img{
    width:90px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
}

.edit{

background:#f39c12;
padding:8px 15px;
color:white;
text-decoration:none;
border-radius:5px;

}

.delete{

background:#c0392b;
padding:8px 15px;
color:white;
text-decoration:none;
border-radius:5px;

}

</style>


<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="container">

<h1>Products</h1>

<a class="add" href="add_products.php">
<i class="fa-solid fa-plus"></i>
Add Product
</a>

<table>

<tr>

<th>ID</th>

<th>Image</th>

<th>Name</th>

<th>Category</th>

<th>Ingredients</th>

<th>Price</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<img src="../images/<?php echo $row['image']; ?>">

</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['ingredients']; ?></td>

<td>$<?php echo $row['price']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a class="edit"
href="edit_products.php?id=<?php echo $row['id']; ?>">

Edit

</a>

<a class="delete"
href="delete_products.php?id=<?php echo $row['id']; ?>"

onclick="return confirm('Delete this product?')">

Delete

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>
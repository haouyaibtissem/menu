<?php
require_once __DIR__ . "/auth.php";

$sql = "SELECT orders.*, users.fullname
        FROM orders
        LEFT JOIN users
        ON orders.user_id = users.id
        ORDER BY orders.created_at DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Orders</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f5f5f5;
}

.container{

width:95%;
margin:40px auto;

}

h1{

margin-bottom:25px;
color:#0d3b2e;

}

table{

width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 5px 15px rgba(0,0,0,.15);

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

tr:hover{

background:#fafafa;

}

.pending{

color:orange;
font-weight:bold;

}

.preparing{

color:blue;
font-weight:bold;

}

.ready{

color:green;
font-weight:bold;

}

.delivered{

color:#006400;
font-weight:bold;

}

.cancelled{

color:red;
font-weight:bold;

}

.btn{

padding:8px 14px;
text-decoration:none;
border-radius:6px;
color:white;
margin:2px;
display:inline-block;

}

.view{

background:#3498db;

}

.update{

background:#27ae60;

}

.delete{

background:#c0392b;

}

</style>


<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="container">

<h1>Orders</h1>

<table>

<tr>

<th>ID</th>

<th>Customer</th>

<th>Total</th>

<th>Payment</th>

<th>Status</th>

<th>Date</th>

<th>Actions</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

$status = strtolower($row['status']);

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td>$<?php echo number_format($row['total_price'],2); ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td>

<span class="<?php echo $status; ?>">

<?php echo $row['status']; ?>

</span>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a class="btn view"
href="orders_details.php?id=<?php echo $row['id']; ?>">

View

</a>

<a class="btn update"
href="update_order.php?id=<?php echo $row['id']; ?>">

Status

</a>

<a class="btn delete"

onclick="return confirm('Delete this order ?')"

href="delete_order.php?id=<?php echo $row['id']; ?>">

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
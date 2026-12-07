<?php
require_once __DIR__ . "/auth.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = mysqli_query($conn,
    "SELECT * FROM orders WHERE id='$id'");
    $order = mysqli_fetch_assoc($result);
    if(isset($_POST['update'])){
        $status = $_POST['status'];
        $sql = "UPDATE orders 
                SET status='$status'
                WHERE id='$id'";
        if(mysqli_query($conn,$sql)){
            header("Location: orders.php");
            exit();
        }else{
            echo "Error : ".mysqli_error($conn);
        }
    }
}else{
    header("Location: orders.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Update Order</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;
}
.container{
width:500px;
margin:60px auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.2);
}
h2{
text-align:center;
color:#0d3b2e;
}
select{
width:100%;
padding:15px;
font-size:16px;
margin:20px 0;
}
button{
width:100%;
padding:15px;
background:#0d3b2e;
color:white;
border:none;
font-size:18px;
cursor:pointer;
border-radius:8px;
}
button:hover{
background:#b22222;
}
.back{
display:block;
text-align:center;
margin-top:20px;
color:#0d3b2e;
text-decoration:none;
}
</style>

<link rel="stylesheet" href="/css/responsive.css">
</head>
<body>
<div class="container">
<h2>Update Order Status</h2>
<form method="POST">
<select name="status">
<option value="Pending"
<?php if($order['status']=="Pending") echo "selected"; ?>>Pending</option>
<option value="Accepted"
<?php if($order['status']=="Accepted") echo "selected"; ?>>Accepted</option>
<option value="Rejected"
<?php if($order['status']=="Rejected") echo "selected"; ?>>Rejected</option>
<option value="Preparing"
<?php if($order['status']=="Preparing") echo "selected"; ?>>Preparing</option>
<option value="Ready"
<?php if($order['status']=="Ready") echo "selected"; ?>>Ready</option>
<option value="Delivered"
<?php if($order['status']=="Delivered") echo "selected"; ?>>Delivered</option>
<option value="Cancelled"
<?php if($order['status']=="Cancelled") echo "selected"; ?>>Cancelled</option>
</select>
<button name="update">Update Status</button>
</form>
<a class="back" href="orders.php">
← Back to Orders</a>
</div>
</body>
</html>
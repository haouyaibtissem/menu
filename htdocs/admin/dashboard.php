<?php
require_once __DIR__ . "/auth.php";
// Statistics
$totalProducts = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products")
)['total'];
$totalOrders = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders")
)['total'];
$totalUsers = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users WHERE role='customer'")
)['total'];
$totalReservations = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total FROM reservations")
)['total'];
$totalMessages = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total FROM contact_messages")
)['total'];
$totalReviews = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total FROM reviews")
)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Bella Italiano Admin</title>
<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="/css/responsive.css">
</head>
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}
body{
    display:flex;
    background:#f4f4f4;
}
.sidebar{
    width:250px;
    height:100vh;
    background:#0d3b2e;
    position:fixed;
    padding-top:30px;
}
.sidebar h2{
    color:#fff;
    text-align:center;
    margin-bottom:40px;
}
.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:18px 25px;
    transition:.3s;
}
.sidebar a:hover{
    background:#b22222;
}
.sidebar i{
    margin-right:10px;
}
.content{
    margin-left:250px;
    width:100%;
    padding:40px;
}
.content h1{
    margin-bottom:30px;
    color:#0d3b2e;
}
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}
.card{
    background:white;
    border-radius:15px;
    padding:30px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
    transition:.3s;
}
.card:hover{
    transform:translateY(-5px);
}
.card h3{
    font-size:40px;
    color:#b22222;
}
.card p{
    margin-top:15px;
    color:#555;
    font-size:18px;
}
</style>
<body>
<!-- Sidebar -->
<div class="sidebar">
<h2>
🍕 Bella Italiano
</h2>
<a href="dashboard.php"><i class="fa-solid fa-chart-line"></i>Dashboard</a>
<a href="products.php"><i class="fa-solid fa-pizza-slice"></i>Products</a>
<a href="orders.php"><i class="fa-solid fa-cart-shopping"></i>Orders</a>
<a href="reservation.php"><i class="fa-solid fa-calendar"></i>Reservations</a>
<a href="user.php"><i class="fa-solid fa-users"></i>Users</a>
<a href="message.php"><i class="fa-solid fa-envelope"></i>Messages</a>
<a href="reviews.php"><i class="fa-solid fa-star"></i>Reviews</a>
<a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
</div>
<!-- Content -->
<div class="content">
<h1>Dashboard</h1>



<div class="cards">



<div class="card">

<i class="fa-solid fa-pizza-slice"></i>

<h3>

<?php echo $totalProducts; ?>

</h3>

<p>

Products

</p>

</div>





<div class="card">

<i class="fa-solid fa-cart-shopping"></i>

<h3>

<?php echo $totalOrders; ?>

</h3>

<p>

Orders

</p>

</div>





<div class="card">

<i class="fa-solid fa-users"></i>

<h3>

<?php echo $totalUsers; ?>

</h3>

<p>

Customers

</p>

</div>





<div class="card">

<i class="fa-solid fa-calendar"></i>

<h3>

<?php echo $totalReservations; ?>

</h3>

<p>

Reservations

</p>

</div>





<div class="card">

<i class="fa-solid fa-envelope"></i>

<h3>

<?php echo $totalMessages; ?>

</h3>

<p>

Messages

</p>

</div>





<div class="card">

<i class="fa-solid fa-star"></i>

<h3>

<?php echo $totalReviews; ?>

</h3>

<p>

Reviews

</p>

</div>



</div>





<!-- Chart -->


<div class="chart-box">


<h2>

Restaurant Statistics

</h2>


<canvas id="myChart"></canvas>


</div>



</div>





<script>


const ctx = document.getElementById('myChart');


new Chart(ctx, {


type:'bar',


data:{


labels:[

'Products',

'Orders',

'Customers',

'Reservations',

'Messages',

'Reviews'

],



datasets:[{


label:'Number',


data:[


<?php echo $totalProducts; ?>,

<?php echo $totalOrders; ?>,

<?php echo $totalUsers; ?>,

<?php echo $totalReservations; ?>,

<?php echo $totalMessages; ?>,

<?php echo $totalReviews; ?>


]


}]


}



});


</script>



</body>

</html>
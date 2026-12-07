<?php

require_once __DIR__ . "/auth.php";


$sql = "SELECT reservations.*, users.fullname AS user_name

        FROM reservations

        LEFT JOIN users

        ON reservations.user_id = users.id

        ORDER BY reservation_date DESC";


$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>

<html lang="en">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Reservations</title>


<style>


*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}


body{

    background:#f4f4f4;

}



.container{

    width:95%;
    margin:40px auto;

}



h1{

    color:#0d3b2e;
    margin-bottom:25px;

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



.accepted{

    color:green;
    font-weight:bold;

}



.rejected{

    color:red;
    font-weight:bold;

}



.btn{

    padding:8px 12px;
    text-decoration:none;
    color:white;
    border-radius:6px;
    margin:3px;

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


<h1>Reservations</h1>



<table>


<tr>

<th>ID</th>

<th>Customer</th>

<th>Phone</th>

<th>Email</th>

<th>Date</th>

<th>Time</th>

<th>Guests</th>

<th>Status</th>

<th>Actions</th>

</tr>



<?php


while($row=mysqli_fetch_assoc($result)){


$status = strtolower($row['status']);


?>


<tr>


<td>

<?php echo $row['id']; ?>

</td>



<td>

<?php echo $row['fullname']; ?>

</td>



<td>

<?php echo $row['phone']; ?>

</td>



<td>

<?php echo $row['email']; ?>

</td>



<td>

<?php echo $row['reservation_date']; ?>

</td>



<td>

<?php echo $row['reservation_time']; ?>

</td>



<td>

<?php echo $row['guests']; ?>

</td>



<td>

<span class="<?php echo $status; ?>">

<?php echo $row['status']; ?>

</span>

</td>



<td>


<a class="btn update"

href="edit_reservation.php?id=<?php echo $row['id']; ?>">

Status

</a>



<a class="btn delete"

href="delete.reservation.php?id=<?php echo $row['id']; ?>"

onclick="return confirm('Delete this reservation?')">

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
<?php

require_once __DIR__ . "/auth.php";


if(isset($_GET['id'])){


    $id = $_GET['id'];


    // جلب معلومات الحجز
    $result = mysqli_query($conn,

    "SELECT * FROM reservations WHERE id='$id'");


    $reservation = mysqli_fetch_assoc($result);



    if(isset($_POST['update'])){


        $status = $_POST['status'];



        $sql = "UPDATE reservations

                SET status='$status'

                WHERE id='$id'";



        if(mysqli_query($conn,$sql)){


            header("Location: reservation.php");
            exit();


        }else{


            echo "Error : ".mysqli_error($conn);


        }

    }



}else{


    header("Location: reservation.php");
    exit();

}


?>

<!DOCTYPE html>

<html lang="en">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Update Reservation</title>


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


<h2>Update Reservation</h2>



<form method="POST">


<select name="status">


<option value="Pending"

<?php if($reservation['status']=="Pending") echo "selected"; ?>>

Pending

</option>



<option value="Accepted"

<?php if($reservation['status']=="Accepted") echo "selected"; ?>>

Accepted

</option>



<option value="Rejected"

<?php if($reservation['status']=="Rejected") echo "selected"; ?>>

Rejected

</option>



</select>



<button name="update">

Update Status

</button>



</form>



<a class="back" href="reservation.php">

← Back to Reservations

</a>


</div>


</body>

</html>
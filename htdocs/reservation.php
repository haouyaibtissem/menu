<?php
include_once __DIR__ . "/includes/header.php";
?><?php
include("database/config.php");
if(isset($_POST['reserve'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    if (empty($date)) {
    die("Please select a reservation date.");
}
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
    }else{
        $user_id = NULL;
    }
    $sql = "INSERT INTO reservations
    (user_id, fullname, phone, email, reservation_date, reservation_time, guests, status)VALUES('$user_id','$name','$phone','$email','$date','$time','$guests','Pending')";
    if(mysqli_query($conn,$sql)){
         echo "<script>alert('Reservation sent successfully 🍽️');window.location='index.php';</script>";
    }else{
        echo "Error : ".mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Reservation - Bella Italiano</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;

}



.box{

width:450px;
background:white;
margin:50px auto;
padding:30px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.2);

}



h1{

text-align:center;
color:#0d3b2e;

}



input,select{

width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;

}



button{

width:100%;
padding:15px;
background:#0d3b2e;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;
}
button:hover{
background:#b22222;
}
</style>

<link rel="stylesheet" href="/css/responsive.css">
</head>
<body>
<div class="box">
<h1>Book A Table 🍕</h1>
<form method="POST">
<input type="text"name="name"placeholder="Full Name"required>
<input type="text"name="phone"placeholder="Phone Number"required>
<input type="email" name="email"placeholder="Email"required>
<label for="date">Reservation Date</label>
<input type="date" id="date" name="date" required
       style="display:block; width:100%; padding:12px;">

<label for="time">Reservation Time</label>
<input type="time" id="time" name="time" required
       style="display:block; width:100%; padding:12px;">
<select name="guests">
<option value="1">1 Person</option>
<option value="2">2 Persons</option>
<option value="3">3 Persons</option>
<option value="4">4 Persons</option>
<option value="5">5+ Persons</option>
</select>
<button name="reserve">Reserve Now</button>
</form>
</div>
<?php include_once __DIR__ . "/includes/footer.php"; ?>
</body>
</html>
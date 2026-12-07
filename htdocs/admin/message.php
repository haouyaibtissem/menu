<?php

require_once __DIR__ . "/auth.php";


$sql = "SELECT * FROM contact_messages

ORDER BY id DESC";


$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>

<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Messages</title>


<style>

body{

font-family:Arial;
background:#f4f4f4;

}


.container{

width:90%;
margin:40px auto;

}


table{

width:100%;
background:white;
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

</style>



<link rel="stylesheet" href="/css/responsive.css">
</head>


<body>


<div class="container">


<h1>
Customer Messages
</h1>


<table>


<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Subject</th>

<th>Message</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result)){


?>


<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['fullname']; ?>
</td>


<td>
<?php echo $row['email']; ?>
</td>


<td>
<?php echo $row['subject']; ?>
</td>


<td>
<?php echo $row['message']; ?>
</td>


</tr>


<?php

}

?>


</table>


</div>


</body>


</html>
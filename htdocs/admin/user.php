<?php
require_once __DIR__ . "/auth.php";
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Users - Bella Italiano Admin</title>
<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<style>
.container{
/* margin-left:260px; */
padding:40px;
justify-content: center;
}
h1{
color:#0d3b2e;
margin-bottom:30px;
}
table{
width:100%;
background:white;
border-collapse:collapse;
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
background:#f8f8f8;
}
.customer{
color:green;
font-weight:bold;
}
.admin{
color:#b22222;
font-weight:bold;
}
.delete{
background:#b22222;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:6px;
}
</style>

<link rel="stylesheet" href="/css/responsive.css">
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
<h1><i class="fa-solid fa-users"></i>Customers</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>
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
<span class="<?php echo $row['role']; ?>">
<?php echo $row['role']; ?>
</span>
</td>
<td>
<a class="delete"href="delete_user.php?id=<?php echo $row['id']; ?>"onclick="return confirm('Delete this user?')">Delete</a>
</td>
</tr>
<?php
}
?>
</table>
</div>
</body>
</html>
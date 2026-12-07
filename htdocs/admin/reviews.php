<?php
require_once __DIR__ . "/auth.php";
$sql = "SELECT * FROM reviews ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Customer Reviews</title>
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
.stars{
font-size:20px;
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
<div class="container">
<h1>Customer Reviews ⭐</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Rating</th>
<th>Comment</th>
<th>Date</th>
<th>Action</th>
</tr>
<?php
while($row=mysqli_fetch_assoc($result)){
?>
<tr>
<td>
<?php echo $row['id']; ?>
</td>
<td class="stars">
<?php
for($i=0;$i<$row['rating'];$i++){
echo "⭐";
}
?>
</td>
<td>
<?php echo $row['comment']; ?>
</td>
<td>
<?php echo $row['created_at']; ?>
</td>
<td>
<a class="delete"href="delete_review.php?id=<?php echo $row['id']; ?>"onclick="return confirm('Delete this review?')">Delete</a>
</td>
</tr>
<?php
}
?>
</table>
</div>
</body>
</html>
<?php

require_once __DIR__ . "/auth.php";

if(isset($_POST['add'])){

    $category = $_POST['category'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $ingredients = $_POST['ingredients'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"../images/".$image);

    $sql = "INSERT INTO products
    (category_id,name,description,ingredients,price,image,status)

    VALUES

    ('$category','$name','$description','$ingredients','$price','$image','$status')";

    if(mysqli_query($conn,$sql)){
        header("Location: products.php");
    }else{
        echo "Error!";
    }

}

?>

<!DOCTYPE html>

<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Add Product</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* Form Container */
.container {
    width: 600px;
    max-width: 95%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    border-top: 5px solid #b99542;
    box-shadow: 0 5px 18px rgba(13, 59, 46, 0.12);
}

/* Title */
h2 {
    text-align: center;
    color: #0d3b2e;
    border-bottom: 2px solid #d4bd7a;
    padding-bottom: 15px;
}

/* Inputs */
input,
textarea,
select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    font-size: 16px;
    font-family: Arial;
    border: 1px solid #d8d5c8;
    border-radius: 7px;
    background: #fafaf7;
    outline: none;
    transition: 0.3s;
}

input:focus,
textarea:focus,
select:focus {
    border-color: #b99542;
    box-shadow: 0 0 5px rgba(185, 149, 66, 0.4);
}

/* Button */
button {
    width: 100%;
    padding: 15px;
    background: #0d3b2e;
    color: white;
    font-size: 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #a52e36;
}

/* Labels */
label {
    color: #526344;
    font-weight: bold;
}

</style>


<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="container">

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Category</label>

<select name="category">

<?php

$result=mysqli_query($conn,"SELECT * FROM categories");

while($cat=mysqli_fetch_assoc($result)){

?>

<option value="<?php echo $cat['id']; ?>">

<?php echo $cat['name']; ?>

</option>

<?php

}

?>

</select>

<label>Product Name</label>

<input
type="text"
name="name"
required>

<label>Description</label>

<textarea
name="description"
rows="4"></textarea>

<label>Ingredients</label>

<textarea
name="ingredients"
rows="4"></textarea>

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
required>

<label>Image</label>

<input
type="file"
name="image"
required>

<label>Status</label>

<select name="status">

<option value="Available">

Available

</option>

<option value="Unavailable">

Unavailable

</option>

</select>

<button
name="add">

Add Product

</button>

</form>

</div>

</body>

</html>
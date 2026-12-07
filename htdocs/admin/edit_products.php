<?php

require_once __DIR__ . "/auth.php";

$id = $_GET['id'];

// Récupérer les informations du produit
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);

// Modifier le produit
if(isset($_POST['update'])){

    $category = $_POST['category'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $ingredients = $_POST['ingredients'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    // Vérifier si une nouvelle image est envoyée
    if($_FILES['image']['name'] != ""){

        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "../images/".$image);

    }else{

        $image = $product['image'];

    }

    $sql = "UPDATE products SET

    category_id='$category',
    name='$name',
    description='$description',
    ingredients='$ingredients',
    price='$price',
    image='$image',
    status='$status'

    WHERE id='$id'";

    if(mysqli_query($conn,$sql)){

        header("Location: products.php");
        exit();

    }else{

        echo "Error : ".mysqli_error($conn);

    }

}

?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">

<title>Edit Product</title>

<style>

body{

font-family:Arial;
background:#f4f4f4;

}

.container{

width:600px;
margin:40px auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.2);

}

h2{

text-align:center;
color:#0d3b2e;

}

input,
textarea,
select{

width:100%;
padding:12px;
margin:10px 0;
font-size:16px;

}

img{

width:150px;
height:120px;
object-fit:cover;
border-radius:10px;
display:block;
margin:10px auto;

}

button{

width:100%;
padding:15px;
background:#0d3b2e;
color:white;
font-size:18px;
border:none;
cursor:pointer;

}

button:hover{

background:#b22222;

}

</style>


<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="container">

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Category</label>

<select name="category">

<?php

$cats = mysqli_query($conn,"SELECT * FROM categories");

while($cat = mysqli_fetch_assoc($cats)){

?>

<option
value="<?php echo $cat['id']; ?>"
<?php if($cat['id']==$product['category_id']) echo "selected"; ?>>

<?php echo $cat['name']; ?>

</option>

<?php } ?>

</select>

<label>Product Name</label>

<input
type="text"
name="name"
value="<?php echo $product['name']; ?>"
required>

<label>Description</label>

<textarea
name="description"
rows="4"><?php echo $product['description']; ?></textarea>

<label>Ingredients</label>

<textarea
name="ingredients"
rows="4"><?php echo $product['ingredients']; ?></textarea>

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
value="<?php echo $product['price']; ?>"
required>

<label>Current Image</label>

<img src="../images/<?php echo $product['image']; ?>">

<label>New Image (optional)</label>

<input
type="file"
name="image">

<label>Status</label>

<select name="status">

<option value="Available"
<?php if($product['status']=="Available") echo "selected"; ?>>

Available

</option>

<option value="Unavailable"
<?php if($product['status']=="Unavailable") echo "selected"; ?>>

Unavailable

</option>

</select>

<button
type="submit"
name="update">

Update Product

</button>

</form>

</div>

</body>

</html>
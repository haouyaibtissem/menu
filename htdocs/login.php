<?php
include("database/config.php");
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        if($password == $user['password']){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            if($user['role'] == "admin"){
                header("Location: admin/dashboard.php");
                exit();
            }
            else{
                header("Location: index.php");
                exit();
            }
        }else{
            $error = "Wrong password";
        }
    }else{
        $error = "Email not found";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Login - Bella Italiano</title>
<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}
.login-box{
    width:400px;
    background:white;
    margin:100px auto;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);

}


h2{

    text-align:center;
    color:#0d3b2e;

}


input{

    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;

}


button{

    width:100%;
    padding:14px;
    background:#0d3b2e;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;

}


button:hover{

    background:#b22222;

}


.error{

    color:red;
    text-align:center;

}


.register{

    text-align:center;
    margin-top:15px;

}


a{

    color:#0d3b2e;

}
</style>

<link rel="stylesheet" href="/css/responsive.css">
</head>
<body>
<div class="login-box">
<h2>Bella Italiano</h2>
<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>
<form method="POST">
<input type="email"name="email"placeholder="Email"required>
<input type="password"name="password"placeholder="Password"required>
<button name="login">Login</button>
</form>
<div class="register">
Don't have an account?
<a href="register.php">Register</a>
</div>
</div>
</body>
</html>

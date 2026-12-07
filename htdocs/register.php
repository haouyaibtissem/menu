<?php
include("database/config.php");
if(isset($_POST['register'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check)>0){
        $error = "Email already exists";
    }else{
        $sql = "INSERT INTO users
        (fullname,email,password,phone,role)VALUES
        ('$fullname','$email','$password','$phone','customer')";
        if(mysqli_query($conn,$sql)){
            echo " <script>alert('Account created successfully');
             window.location='login.php';
            </script> ";
        }else{
            $error = "Registration failed";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Register - Bella Italiano</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;

}



.register-box{

width:450px;
background:white;
margin:70px auto;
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
font-size:16px;
cursor:pointer;

}



button:hover{

background:#b22222;

}



.error{

color:red;
text-align:center;
}
.login{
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
<div class="register-box">
<h2>Create Account</h2>
<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>
<form method="POST">
<input type="text"name="fullname"placeholder="Full Name"required>
<input type="email"name="email"placeholder="Email"required>
<input type="text"name="phone"placeholder="Phone Number"required>
<input type="password"name="password"placeholder="Password"required>
<button name="register">Register</button>
</form>
<div class="login">
Already have an account?
<a href="login.php">Login</a>
</div>
</div>
</body>
</html>
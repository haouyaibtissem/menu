 <?php
include("database/config.php");

if(isset($_POST['reserve'])){

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['reservation_date'];
    $time = $_POST['reservation_time'];
    $guests = $_POST['guests'];

    $sql = "INSERT INTO reservations
    (user_id, fullname, email, phone, reservation_date, reservation_time, guests, status)
    VALUES
    ('$user_id','$fullname','$email','$phone','$date','$time','$guests','Pending')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Reservation confirmed successfully');</script>";
    }else{
        echo mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="..\styles\style.css">
    <script src="../script/java.js"></script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=home" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
<style>
@import url('https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap');
html{
    scroll-behavior: smooth;
}
body{
    height: 100%;
}
header{
    display: flex;
    background-color: black;
    height:500px;
    background-image: url("images/background.png");
    background-repeat: no-repeat;
    background-position: right;
    border-radius: 20px;
}
img{
  width: 20px;
  height: 3px;  
}
.icon-btn {
    position: relative;
    font-size: 22px;
    color: white;
    background: none;
    border: none;
    margin-left: 300px;
    margin-right: 10px;
}
.cart-icon span {
    position: absolute;
    top: -12px;
    right: -12px;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9805e;
    color: white;
    border-radius: 50%;
    font-size: 12px;
}
.add-cart {
    width: 45px;
    height: 45px;
    border: 1px solid rgb(4, 64, 4);
    border-radius: 7px;
    color: rgb(4, 64, 4);
    font-size: 17px;
    transition: 0.3s;
}
.add-cart:hover {
    background: rgb(4, 64, 4);
    color: white;
}
.cart-panel {
    position: fixed;
    top: 0;
    right: -400px;
    width: 380px;
    height: 100vh;
    background: white;
    padding: 25px;
    box-shadow: -10px 0 30px rgba(0, 0, 0, 0.15);
    z-index: 1000;
    transition: 0.4s;
}
.cart-panel.active {
    right: 0;
}
.cart-header {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding-bottom: 20px;

    border-bottom: 1px solid #ddd;
}
.cart-header button {
    font-size: 24px;
}
#cart-items {
    margin-top: 25px;
}
.empty-cart {
    color: #777;
}
.cart-item {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}
.cart-item button {
    color: rgb(4, 64, 4);
}
.cart-total {
    margin-top: 30px;
}
.brand{
    display: flex;
    flex-direction: column;
    line-height: 1;
    color: white;
}
.logo{
    font-family: Great Vibes;
    font-size: 30px;
    margin: 0;
    color: white;
}
#a1{
    font-family: Cormorant Garamond;
    font-size: 12px;
    margin: 0;
    color: white;
    margin-top: 2px;
    margin-bottom: 2px;
}

#z1{
    margin-left: 150px;
}
.e1{
    margin-left: 20px;
}
#b1{
    
    background-color: #eab676;
    border: none;
    padding: 7px;
    border-radius: 7px;
}
a{
    color: white;
    text-decoration: none;
}
a:hover{
    text-decoration: underline #eab676;
    color: #c9a227;
    transition:.8s;  
    text-decoration: none; 
}
p{
    color: white;
    padding-left:20px ;
    font-size: 40px;
    margin-top: 25px;
}
#r1{
    color: rgb(4, 64, 4);
    margin-left: 2px;
}
#t1{
    color: rgb(185, 182, 182);
    margin-left: 20px;
    font-family: Arial, Helvetica, sans-serif;
}
#u1{
    width: 200px;
    height: 20px;
    margin-top: 3px;
    margin-bottom: 3px;
    margin-left: 20px;
}
#y1{
    background-color: rgb(128, 14, 14);
    padding: 7px;
    border: 1px solid black;
    border-radius: 7px;
    margin-left: 20px;
}
#i1{
    background-color: black;
    color: white;
    padding: 7px;
    border: 1px solid goldenrod;
    border-radius: 7px;
    margin-left: 20px;
    
}
#y1:hover , #i1:hover{
    transform:translateY(-5px);
}
.categories{
    width:90%;
    margin:auto;
    margin-top:-45px;
    background:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 10px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.15);
    position:relative;
    z-index:100;
}
.item{
    flex:1;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    cursor:pointer;
    position:relative;
    transition:.3s;
    padding:12px ;
    text-decoration: none;
    color: inherit;
}
.item:not(:last-child)::after{
    content:"";
    position:absolute;
    right:0;
    top:50%;
    transform:translateY(-50%);
    width:1px;
    height:50px;
    background:#ddd;
}
.item i{
    font-size:28px;
    color:#666;
    margin-bottom:8px;
    transition:.3s;   
}
.item p{
    margin:0;
    font-size:15px;
    color:#666;
    transition:.3s;
    align-items: center;
}
.item:hover{
    transform:translateY(-5px);
    text-decoration: none;
}
.item:hover i, .item:hover p, .active i, .active p{
    color:#666;
}
main{
    width:100%;
    
}
main h2{
    text-align:center;
    font-size:40px;  
}
main p{
    text-align:center;
    color:#666;
}
.item:hover i , .item:hover p {
    color:rgb(128, 14, 14) ;
}
.title{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:20px;
    margin:50px 0 20px;
}
.line{
    flex:1;
    height:1px;
    max-width: 150px;
    background:#c9a227;
}
.title h2{
    font-size:40px;
    color:#333;
    font-family:Georgia, serif;
    font-weight:bold;
}
.title h2 span{
    color:#c9a227;
    font-size:20px;
    margin:0 10px;
}
.subtitle{
    font-size: 30px;
    margin-top: -30px;
}
.menu {
    margin-bottom: 40px;
    scroll-margin-top: 120px;
}
h2{
    margin-bottom: 25px;
    margin-top: 40px;
}
.container {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap; 
}
.cards{
    display: flex;
    gap: 10px;
    width: 100%;
}
.n1 {
    flex: 1;
    min-width: 250px; 
    width: calc((100% - 60px)/4);
    border: 1px solid #e0e0e0; 
    border-radius: 15px;
    overflow: hidden; 
    background: #ffffff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); 
    display: flex;
    flex-direction: column; 
    margin: 0%;
    padding: 0%;
}
.x1 {
    width: 100%;
    height: 350px;
    object-fit: cover;
    display: block;
}
.content{
    padding: 15px;
}
.content p{
    font-size: 25px;
    margin: 0 0 10px 0;
    color: black;
    font-weight: bold;
}
#m1{
    display: flex;
    justify-content: flex-start;
    color: #333;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 15px;
}
.price{
    color: red;
    font-size: 30px;
    font-weight: bold;
}
.forms-container{
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
}
#n6,#n7{
    width:50%;
}
#n6{
    border: none;
    border-radius: 20px;
    background-color: rgb(18, 35, 2);
    width: 45%;
    height: 370px;
}
#h3{
    margin-top:-7px ;
}
#b8{
    font-size: 12px;
    font-family: Arial, Helvetica, sans-serif;
    margin-top: -30px;
    color: #e0e0e0;
    margin-bottom: 20px;
}
label{
    color: #e0e0e0;
    margin-left: 10px;
}
input{
    background-color:rgb(18, 35, 2);
    border-radius: 7px;
    border: 1px solid goldenrod;
    padding: 3px;
    color: gray;
}
#f5{
    background-color: #eab676;
    padding: 3px; 
    border: 1px solid #eab676;
    border-radius: 7px;
    margin-left: 140px;
}
#n7{
    border: none;
    border-radius: 20px;
    background-color: rgb(121, 7, 7);
    width: 45%;
    height: 370px;
}
#n7 label{
    margin-top: 30px;
}
#n7 input{

    background-color:rgb(121, 7, 7) ;
}
#n6 h2 , #n7 h2{
    color: rgb(248, 243, 199);
    font-size: 25px;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 20px;
    margin-left: 100px;

}
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}
body{
background:#f7f5f2;
}
.services{
width:100%;
background:white;
border-radius:18px;
display:grid;
box-shadow:0 5px 20px rgba(0,0,0,.08);
}
.service-box{
display:flex;
align-items:center;
padding:30px;
border-right:1px solid #ececec;
}
.service-box:last-child{
border:none;
}
.service-box i{
font-size:45px;
color:#c89b5b;
}
.service-box h3{
font-size:18px;
margin-bottom:8px;
}
.service-box p{
font-size:15px;
color:#666;
line-height:1.6;
}
.footer-section{
    background:#121212;
    color:white;
    margin-top:50px;
    padding-top:50px;
    width:  100%;
}
.footer-section .footer{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:2fr 1fr 1fr 2fr 2fr;
    gap:40px;
}
.footer-section .footer-box{
    display:flex;
    flex-direction:column;
}
.footer-section .footer-box h2{
    font-size:16px;
    margin-bottom:20px;
    color:white;
}
.footer-section .footer-box a{
    color:#d8d8d8;
    text-decoration:none;
    margin-bottom:12px;
    transition:.3s;
}
.footer-section .footer-box a:hover{
    color:#c89b5b;
}
.footer-section .footer-box p{
    color:#bdbdbd;
    line-height:1.8;
    margin-bottom:10px;
    font-size: 16px;
}
.footer-section .footer-box i{
    color:#c89b5b;
    margin-right:10px;
}
.footer-section .logo h1{
    font-size:45px;
    font-family:Great Vibes;
    margin-bottom:15px;
    color:white;
}
.footer-section .logo span{
    display:block;
    font-size:22px;
    letter-spacing:3px;
    color:#c89b5b;
}
.footer-section .social{
    display:flex;
    gap:15px;
    margin-top:20px;
}
.footer-section .social a{
    width:42px;
    height:42px;
    border:1px solid #555;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    transition:.3s;
}
.footer-section .social a:hover{
    background:#c89b5b;
    border-color:#c89b5b;
    color:white;
}
.footer-section .footer-box input{
    width:100%;
    padding:14px;
    background:#1f1f1f;
    border:1px solid #444;
    border-radius:6px;
    color:white;
    outline:none;
    margin-top:15px;
}
.footer-section .footer-box input::placeholder{
    color:#999;
}
.footer-section .footer-box button{
    width:100%;
    margin-top:15px;
    padding:14px;
    background:#b71c1c;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    transition:.3s;
}
.footer-section .footer-box button:hover{
    background:#d32f2f;
}
.footer-section .copyright{
    margin-top:40px;
    border-top:1px solid #2d2d2d;
    padding:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
}
.footer-section .copyright p{
    color:#bdbdbd;
    font-size: 10px;
    margin-top: -4px;
}
.italy{
    width:70px;
    height:5px;
    border-radius:20px;
    background:linear-gradient(
        to right,
        green 33%,
        white 33%,
        white 66%,
        red 66%
    );
}
#j5{
    font-family: 'Times New Roman', Times, serif;
    margin-top: -10px;
}
.services{
    width:90%;
    height: 100px;
    margin:60px auto 0;
    background:#fff;
    border-radius:18px;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}
.services .service-box{
    display:flex;
    align-items:center;
    gap:20px;
    padding:30px;
    border-right:1px solid #ececec;
}
.services .service-box:last-child{
    border-right:none;
}
.services .service-box i{
    font-size:42px;
    color:#c89b5b;
}
.services .service-box h3{
    font-size:10px;
    margin-top: -10px;
    margin-bottom:8px;
    color:#111;
}
.services .service-box p{
    color:#666;
    line-height:1.6;
    font-size:10px;
}
.n1{
    position: relative;
    overflow: hidden;
}
.content{
    position: absolute;
    bottom: -100%;
    left: 0;
    width: 100%;
    background: rgba(255,255,255,.95);
    padding: 20px;
    transition: .5s ease;
}
.n1:hover .content{
    bottom: 0;
}
.n1 img{
    transition: .5s;
}
.n1:hover img{
    transform: scale(1.15);
}
.checkout-btn{
    display:block;
    text-align:center;
    background:#b22222;
    color:white;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    margin-top:15px;
}

.checkout-btn:hover{
    background:#0d3b2e;
}
textarea,#s9{

width:40%;
padding:7px;
border:1px solid #ccc;
border-radius:8px;
font-size:16px;
margin-top:8px;

}

textarea{
width: 300px;
height: 80px;
resize:none;

}
/* MOBILE */

@media (max-width: 600px) {

    .my-order {
        width: 90%;
        box-sizing: border-box;
        padding: 18px;
    }

    #countdown {
        font-size: 35px;
    }

    .stars {
        font-size: 32px;
    }

    #sendOrderBtn {
        width: 90%;
    }

}
/* =================================
   MOBILE RESPONSIVE - FINAL VERSION
   Desktop design remains unchanged
================================= */

@media screen and (max-width: 768px) {

    *, *::before, *::after {
        box-sizing: border-box;
    }

    html, body {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    body {
        margin: 0;
    }

    img {
        max-width: 100%;
    }

    /* HEADER */

    header {
        width: 100%;
        height: auto;
        min-height: 650px;
        border-radius: 0 0 16px 16px;
        background-size: contain;
        background-position: center bottom;
        background-repeat: no-repeat;
        background-color: black;
    }

    header nav {
        width: 100%;
        padding: 18px 14px 230px;
    }

    header nav table {
        width: 100%;
        display: block;
    }

    header nav table tbody,
    header nav table tr {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 10px 14px;
    }

    header nav table td {
        display: inline-flex;
        align-items: center;
        padding: 4px 2px;
    }

    header nav table a {
        font-size: 12px;
    }

    .brand {
        margin: 0 auto;
    }

    .icon-btn {
        margin: 0;
    }

    header nav p {
        text-align: center;
        font-size: clamp(25px, 8vw, 42px);
    }

    #r1 {
        font-size: clamp(38px, 12vw, 64px);
    }

    #u1 {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 12px auto;
    }

    #t1 {
        display: block;
        text-align: center;
    }

    #b1, #y1, #i1 {
        margin: 8px 4px;
        max-width: 100%;
    }


    /* CATEGORIES */

    .categories {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        padding: 12px;
    }


    /* MENU */

    .menu {
        width: 100%;
        padding: 20px 12px;
    }

    .menu-container,
    .products,
    .product-container {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
    }

    .product-card,
    .menu-card,
    .card {
        min-width: 0;
        width: 100%;
    }

    .product-card img,
    .menu-card img,
    .card img {
        width: 100%;
        max-width: 100%;
        object-fit: cover;
    }


    /* FOOD CARDS */

    .cards,
    .container {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        width: 100%;
    }

    .n1 {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        margin: 0;
        overflow: hidden;
    }

    /* FOOD IMAGES */

    .n1 .x1 {
        display: block;
        width: 100% !important;
        max-width: 100% !important;
        height: 260px !important;
        object-fit: cover !important;
        object-position: center;
        margin: 0;
        padding: 0;
        transform: none !important;
    }

    .n1:hover .x1 {
        transform: none !important;
    }

    /* FOOD CONTENT */

    .n1 .content {
        position: absolute;
        bottom: -100%;
        left: 0;
        width: 100%;
        padding: 15px;
        background: white;
        overflow-wrap: anywhere;
        transition: bottom 0.4s ease;
        z-index: 2;
    }

    .n1.show-content .content {
        bottom: 0;
    }


    /* CART */

    .cart-panel {
        width: min(100%, 380px);
        right: -105%;
        padding: 18px;
    }

    .cart-panel.active {
        right: 0;
    }


    /* SERVICES */

    .services {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        width: calc(100% - 24px);
        height: auto;
        margin: 28px auto;
    }

    .services .service-box {
        padding: 16px 12px;
        gap: 10px;
        border-bottom: 1px solid #ececec;
    }

    .services .service-box i {
        font-size: 28px;
    }


    /* FORMS */

    .forms-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 100%;
        padding: 10px;
    }

    #n6, #n7 {
        width: 100%;
        max-width: 100%;
        height: auto;
        min-height: 350px;
        padding: 15px;
        margin: 0;
    }

    #n6 h2, #n7 h2 {
        margin: 15px 0;
        font-size: 20px;
        justify-content: center;
        text-align: center;
    }

    #b8 {
        margin: 10px 0 20px;
        text-align: center;
    }

    #n6 input, #n7 input,
    #n6 select, #n7 select {
        width: 100%;
        max-width: 100%;
        margin: 5px 0;
        padding: 10px;
    }

    #f5 {
        margin: 15px 0;
        width: 100%;
        padding: 10px;
    }


    /* FOOTER */

    .footer-section {
        padding: 28px 16px;
    }

    .footer-section .copyright {
        gap: 10px;
        text-align: center;
    }
}


/* =================================
   SMALL PHONES
================================= */

@media screen and (max-width: 480px) {

    header {
        min-height: 620px;
        background-size: 100% auto;
        background-position: center bottom;
    }

    header nav {
        padding-bottom: 180px;
    }

    header nav table tbody,
    header nav table tr {
        gap: 8px;
    }

    .categories {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .menu-container,
    .products,
    .product-container {
        grid-template-columns: 1fr;
    }

    .services {
        grid-template-columns: 1fr;
    }

    .services .service-box {
        border-right: 0;
    }

    .cart-panel {
        padding: 14px;
    }

    .n1 .x1 {
        height: 230px !important;
    }
}
</style>
</head>
<body>
    <header>
        <nav>
            <table>
                 <tr>
                    <td rowspan="2">
                        <div class="brand">
                               <span class="logo">Bella</span>
                               <span id="a1">ITALIANO</span>
                               <div class="italy"></div>
                        </div>
                    </td>
                    <td><a id="z1" href="#">HOME</a></td>
                    <td><a class="e1" href="#OUR-MENU">MENU</a></td>
                    <td><a class="e1" href="about.php">ABOUT</a></td>
                    <td><a class="e1" href="#n6">RESERVATION</a></td>
                    <td><a class="e1" href="#n7">DELIVERY</a></td>
                    <td><a class="e1" href="contact.php">CONTACT</a></td>
                    <td><button class="icon-btn cart-icon"  onclick="showCart()" >
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span id="cart-count">0</span>
                    </button></td>
                    <td><button id="b1"> <a href="#OUR-MENU">ORDER NOW</a></button></td>
                </tr>
            </table>
            <p>AUTHENTIC <br><span id="r1">ITALIAN</span> CUISINE</p> 
            <img id="u1" src="images/trait.jpg" alt=""> <br>
            <span id="t1">Made with love, served with passion.</span> <br>
            <span id="t1">Discover the rich flavor of Italy.</span> <br>  <br> <br><br>
            <button id="y1"><a href="#OUR-MENU"> &#9776 VIEW MENU</a></button>
            <button id="i1"><a href="#n6">&#x1F5D3 RESERVE A TABLE</a> </button>  
        </nav>
    </header>
    <main>
        <section class="categories">

    <a href="#pizza" class="item active">
        <i class="fa-solid fa-pizza-slice"></i>
        <p>Pizza</p>
    </a>

    <a href="#pasta" class="item">
        <i class="fa-solid fa-bowl-food"></i>
        <p>Pasta</p>
    </a>

    <a href="#starters" class="item">
        <i class="fa-solid fa-cheese"></i>
        <p>Starters</p>
    </a>

    <a href="#salads" class="item">
        <i class="fa-solid fa-leaf"></i>
        <p>Salads</p>
    </a>

    <a href="#desserts" class="item">
        <i class="fa-solid fa-ice-cream"></i>
        <p>Desserts</p>
    </a>

    <a href="#drinks" class="item">
        <i class="fa-solid fa-mug-hot"></i>
        <p>Drinks</p>
    </a>

    <a href="#specials" class="item">
        <i class="fa-solid fa-star"></i>
        <p>Specials</p>
    </a>

</section>
    <section class="title">
    <div class="line"></div>
    <h2> <span id="OUR-MENU">✧</span>OUR MENU <span>✧</span></h2>
    <div class="line"></div>
</section>
<p class="subtitle">Fresh ingredients, authentic recipes.</p>
<section class="menu" id="pizza">
    <h2>PIZZA</h2> <br>
<div class="cards">
    <div class="n1">
    <img class="x1" src="images/margherita.jpg" alt="">
    <div class="content">
        <p>Margherita</p>
        <span id="m1">Tomato sauce, Mozzarella, Fresh basil, Olive oil.</span> <br>
        <span class="price">12.50£</span><br>
        <a href="add_to_cart.php?id=1" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div> </div>
    <div class="n1">
    <img class="x1" src="images/napolitano.jpg" alt="">
    <div class="content">
        <p>Napolitano</p>
        <span id="m1">Tomato sauce, Mozzarella, Fresh basil, Olive oil.</span> <br>
        <span class="price">15.50£</span> <br>
        <a href="add_to_cart.php?id=3" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div>
    </div>
    <div class="n1">
    <img class="x1" src="images/pepperoni.jpg" alt="">
    <div class="content">
        <p>Pepperoni</p>
        <span id="m1">Tomato sauce, Mozzarella, Pepperoni, Olive oil.</span> <br>
        <span class="price">17.50£</span> <br>
        <a href="add_to_cart.php?id=4" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div>
    </div>
    <div class="n1">
    <img class="x1" src="images/funghi.jpg" alt="">
    <div class="content">
        <p>Funghi</p>
        <span id="m1">Tomato sauce, Mozzarella, Mushroom.</span> <br>
        <span class="price">16.55£</span> <br>
        <a href="add_to_cart.php?id=2" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div>
    </div>
</div>
    <br>
    </section>
    <section class="menu" id="pasta">
    <h2>PASTA</h2> <br>
    <div class="container">
    <div class="n1">
        <img class="x1" src="images/lasagna.jpg" alt="">
        <div class="content">
        <p>Lasagna</p>
        <span id="m1">Ground beef, Tomato sauce, Béchamel sauce, Mozzarella cheese, Parmesan cheese.</span> <br>
        <span class="price">14.00£</span> <br>
        <a href="add_to_cart.php?id=5" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div>
    </div>
        <div class="n1">
        <img class="x1" src="images/spaghetti.jpg" alt="">
        <div class="content">
        <p>Spaghetti</p>
        <span id="m1">Spaghetti pasta, Tomato sauce, Olive oil, Parmesan cheese, Fresh basil.</span> <br>
        <span class="price">10.00£</span> <br>
        <a href="add_to_cart.php?id=7" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div>
    </div>
        <div class="n1">
        <img class="x1" src="images/cannelloni.jpg" alt="">
        <div class="content">
        <p>Cannelloni</p>
        <span id="m1">Cannelloni pasta, Tomato sauce, Olive oil, Parmesan cheese, Fresh basil.</span> <br>
        <span class="price">14.80£</span> <br>
        <a href="add_to_cart.php?id=8" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/pasta.jpg" alt="">
        <div class="content">
        <p>Pasta</p>
        <span id="m1">Pasta, Cream sauce, Grilled chicken, Mushrooms, Parmesan cheese, Parsley.</span> <br>
        <span class="price">12.50£</span> <br>
        <a href="add_to_cart.php?id=5" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    </div>
    <br>
     </section>
    <section class="menu" id="starters">
    <h2>STARTERS</h2> <br>
    <div class="container">
    <div class="n1">
    <img class="x1" src="images/crevette.jpg" alt="">
    <div class="content">
        <p>Shrimp Crostini</p>
        <span id="m1">shrimp, Avocado, toast; Parsley.</span> <br><br>
        <span class="price">19.99£</span> <br>
        <a href="add_to_cart.php?id=10" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
    <img class="x1" src="images/cornetti.jpg" alt="">
    <div class="content">
        <p>Cornetti</p>
        <span id="m1">Cream cheeze, Parsley</span> <br><br>
        <span class="price">12.50£</span> <br>
        <a href="add_to_cart.php?id=11" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
    <img class="x1" src="images/bruschetta.jpg" alt="">
    <div class="content">
        <p>Bruschetta</p>
        <span id="m1">Toast, cherry tomatoes, parmesan cheeze, Parsley.</span> <br>
        <span class="price">12.50£</span> <br>
        <a href="add_to_cart.php?id=9" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/ricotta.jpg" alt="">
    <div class="content">
        <p>Ricotta</p>
        <span id="m1">Ricotta cheeze, olive, olive oil,Toast. </span> <br>
        <span class="price">12.50£</span> <br>
        <a href="add_to_cart.php?id=12" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

    </div>
    </div>
    </div>
    <br>
    </section>
    <section class="menu" id="salads">
    <h2>SALADS</h2> <br>
    <div class="container">
    <div class="n1">
        <img class="x1" src="images/Insalata di Mare.jpg" alt="">
        <div class="content">
        <p>Insalata di Mare</p>
        <span id="m1">Shrimp, Calamari, Mussels, Octopus, Cherry tomatoes, Mixed greens, Extra virgin olive oil, Fresh parsley.</span> <br>
        <span class="price">16.50£</span> <br>
        <a href="add_to_cart.php?id=13" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/pasta insalata.jpg" alt="">
        <div class="content">
        <p>Pasta Insalata</p>
        <span id="m1">Pasta, Cherry tomatoes, Cucumber, Black olives, Mozzarella, Red onion, Fresh basil.</span> <br>
        <span class="price">10.50£</span> <br>
        <a href="add_to_cart.php?id=14" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/Panzanella.jpg" alt="">
        <div class="content">
        <p>Panzanella</p>
        <span id="m1">Stale bread, Fresh tomatoes, Cucumber, Red onion, Fresh basil.</span> <br>
        <span class="price">13.59£</span> <br>
        <a href="add_to_cart.php?id=28" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/Caprese Salad.jpg" alt="">
        <div class="content">
        <p>Caprese salad</p>
        <span id="m1">Fresh mozzarella, Ripe tomatoes, Fresh basil leaves, Extra virgin olive oil.</span> <br>
        <span class="price">21.50£</span> <br>
        <a href="add_to_cart.php?id=27" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
</section>
    <br>
    </section>
    <section class="menu" id="desserts">
    <h2>DESSERTS</h2> <br>
    <div class="container">
    <div class="n1">
        <img class="x1" src="images/gelato.jpg" alt="">
        <div class="content">
        <p>Gelato</p>
        <span id="m1"> Strawberry, blue berry, lemon, Mango.</span> <br><br>
        <span class="price">7.50£</span> <br>
        <a href="add_to_cart.php?id=29" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

        </div>
    </div>
        <div class="n1">
        <img class="x1" src="images/Torta della Nonna.jpg" alt="">
        <div class="content">
        <p>Torta della Nonna</p>
        <span id="m1">Shortcrust pastry, pastry cream, Pine nuts, Powdered sugar.</span> <br><br>
        <span class="price">6.50£</span> <br>
        <a href="add_to_cart.php?id=30" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
        <div class="n1">
        <img class="x1" src="images/panna cotta.jpg" alt="">
        <div class="content">
        <p>Panna Cotta</p>
        <span id="m1">Heavy cream, Sugar, Gelatin, Vanilla, Fresh berries.</span> <br><br>
        <span class="price">9.50£</span> <br>
        <a href="add_to_cart.php?id=15" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
        <div class="n1">
        <img class="x1" src="images/waffles.jpg" alt="">
        <div class="content">
        <p>Waffles</p>
        <span id="m1">Chocolate sauce, Fresh fruits, Whipped cream, Powdered sugar, Ice cream.</span> <br>
        <span class="price">6.50£</span> <br>
        <a href="add_to_cart.php?id=16" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
</section>
    <br>
    </section>
    <section class="menu" id="drinks">
    <h2>DRINKS</h2> <br>
    <div class="container">
    <div class="n1">
        <img class="x1" src="images/la dolce vita.jpg" alt="">
        <div class="content">
        <p>La Dolce Vita</p>
        <span id="m1">Fresh orange juice, Lemon juice, Strawberry syrup, Sparkling water, Fresh mint leaves, Ice cubes.</span> <br>
        <span class="price">4.50£</span> <br>
        <a href="add_to_cart.php?id=17" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
</div>
    </div>
    <div class="n1">
        <img class="x1" src="images/limonata.jpg" alt="">
        <div class="content">
        <p>Limonata</p>
        <span id="m1">Lemon juice, Sparklin water, sugar, Ice cubes.</span> <br><br><br>
        <span class="price">5.50£</span> <br>
        <a href="add_to_cart.php?id=18" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/pena colada.jpg" alt="">
        <div class="content">
        <p>Pena Colada</p>
        <span id="m1">Pineapple juice, Coconut cream, coconut milk, Ice cubes, Fresh pineapple slice, Coconut flakes. </span> <br><br>
        <span class="price">7.50£</span> <br>
        <a href="add_to_cart.php?id=20" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/blue berry.jpg" alt="">
        <div class="content">
        <p>Blue Berry</p>
        <span id="m1">Blue berry, Sparkling water, Ice cubes. </span> <br><br><br>
        <span class="price">7.50£</span> <br>
        <a href="add_to_cart.php?id=19" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
    <br>
    </section>
    <section class="menu" id="specials">
    <h2>SPECIALS</h2> <br>
    <div class="container">
    <div class="n1">
        <img class="x1" src="images/espresso.jpg" alt="">
        <div class="content">
        <p>Espresso</p>
        <span id="m1">Finely ground coffee beans, Hot water.</span> <br>
        <span class="price">4.00£</span> <br>
        <a href="add_to_cart.php?id=21" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/capuccino.jpg" alt="">
        <div class="content">
        <p>Capuccino</p>
        <span id="m1">Espresso, Steamed milk, Milk foam, Cocoa powder.</span> <br>
        <span class="price">6.50£</span> <br>
        <a href="add_to_cart.php?id=22" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>

        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/affogato bliss.jpg" alt="">
        <div class="content">
        <p>Affogato Bliss</p>
        <span id="m1">Vanilla ice cream, Freshly brewed espresso, Chocolate shavings, Whipped cream, Caramel sauce.</span><br>
        <span class="price">12.00£</span> <br>
        <a href="add_to_cart.php?id=26" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/funghi zuppa.jpg" alt=""> 
        <div class="content">
        <p>Zuppa di Funghi</p>
        <span id="m1">Fresh mushrooms, Onion, Chicken broth, Heavy cream, Fresh herbs.</span> <br>
        <span class="price">8.99£</span> <br>
        <a href="add_to_cart.php?id=23" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/zuppa.jpg" alt="">
        <div class="content">
        <p>Zuppa di Pomodoro </p>
        <span id="m1">Fresh tomatoes, Tomato sauce, Onion, Vegetable broth, Fresh basil, Cream.</span> <br>
        <span class="price">8.50£</span> <br>
        <a href="add_to_cart.php?id=24" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
    <div class="n1">
        <img class="x1" src="images/quatro fofrmaggi.jpg" alt="">
        <div class="content">
        <p>Quatro Formaggi</p>
        <span id="m1">Tomato sauce, Mozzarella, Gorgonzola, Parmesan, Fontina. </span> <br>
        <span class="price">10.50£</span> <br>
        <a href="add_to_cart.php?id=25" class="add-cart"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
        </div>
    </div>
    </section>
    </section> 
    <form  method="POST">
    <div class="forms-container" >
    <div id="n6">
        <h2><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#EAC452"><path d="M198.83-142.77q-22.6 0-39.33-16.73-16.73-16.73-16.73-39.33v-576.95q0-22.6 16.73-39.33 16.73-16.73 39.42-16.73h75.39v-70.01h48.84v70.01h315.23v-70.01h47.7v70.01h75q22.69 0 39.42 16.73t16.73 39.33v576.95q0 22.6-16.73 39.33-16.73 16.73-39.33 16.73H198.83Zm574.55-56.15v-576.77q0-4.62-3.84-8.46-3.85-3.85-8.46-3.85H198.92q-4.61 0-8.46 3.85-3.84 3.84-3.84 8.46v576.77q0 4.61 3.84 8.46 3.85 3.84 8.46 3.84h562.16q4.61 0 8.46-3.84 3.84-3.85 3.84-8.46Zm-394.43-88.47h38.82v-160.43q25.81-5.4 43.1-24.13 17.28-18.73 17.28-44.63v-156.03h-33.84v149.46h-29.23v-149.46h-33.85v149.46H352v-149.46h-33.85v155.64q0 26.35 17.4 45.05 17.39 18.7 43.4 24.1v160.43Zm224.05 0h38.85v-384.84q-44.97 2.73-72.22 31.69-27.25 28.95-27.25 73.35v120.79H603v159.01Zm-416.38 88.47v12.3V-788-198.92Z"/></svg> 
            <span id="h3">RESERVE A TABLE</span></h2>
        <p id="b8">Book your table and enjoy a great experience.</p>
        <label for="">Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your full name" required><br><br>
        <label for="">Email</label>
        <input type="email" name="email" placeholder="Enter your email" required><br><br>
        <label for="">Phone Number</label>
        <input type="tel" name="phone" placeholder="Enter your phone number" required><br><br>
        <label for="">Date</label>
        <input type="date" name="reservation_date" required><br><br>
        <label for="">Time</label>
        <input type="time" name="reservation_time" required><br><br>
        <label for="">Guests</label>
        <input type="number" name="guests" min="1" required><br><br>
        <button id="f5" type="submit" name="reserve"> CONFIRM RESERVATION</button>
</form>
    </div>
    <div id="n7">
        <h2><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#EAC452"><path d="M212.87-217.27q-30.12-32.53-27.15-77.88H91.49l10.36-47.89H202.5q12.59-22.43 35.49-36.01 22.91-13.58 50.82-13.58t50.75 13.58q22.84 13.58 36.09 36.01h189.23l88.89-384.33H206.03l1.7-8.01q3.52-17.56 17.04-28.72t31.77-11.16h457.33L678.55-624.2h105.08l110.8 147.56-35.94 181.49h-58.36q2.78 45.35-27.72 77.88-30.5 32.53-76.22 32.53-45.73 0-75.77-32.53-30.05-32.53-27.27-77.88H392.63q2.78 45.35-27.72 77.88-30.49 32.53-76.21 32.53-45.71 0-75.83-32.53ZM634.29-432.5H837l5.88-32.38-83.52-111.44h-92.21L634.29-432.5Zm9.78-254.35 9.7-40.52L565-343.04l9.3-40.11 32.37-140.56 37.4-163.14ZM49.76-440.78l11.88-47.89h193.53l-11.89 47.89H49.76Zm80.02-140.55 11.96-47.89h233.45l-11.96 47.89H129.78Zm158.86 348.7q23.78 0 39.94-16.45 16.16-16.45 16.16-39.56 0-23.78-16.18-39.94-16.19-16.16-39.57-16.16-23.37 0-39.87 16.18-16.49 16.19-16.49 39.57 0 23.37 16.45 39.87 16.45 16.49 39.56 16.49Zm407.5 0q23.78 0 39.94-16.45 16.16-16.45 16.16-39.56 0-23.78-16.18-39.94-16.19-16.16-39.57-16.16-23.37 0-39.87 16.18-16.49 16.19-16.49 39.57 0 23.37 16.45 39.87 16.45 16.49 39.56 16.49Z"/></svg> DELIVERY SERVICE</h2>
        <p id="b8">We deliver your favorite meals to your doorstep.</p>
        <label for="">Full Name</label>
        <input type="text" placeholder="enter your full name"><br><br>
        <label for="">Email</label>
        <input type="email" placeholder="Enter your email" ><br><br>
        <label for="">Phone Number</label>
        <input type="tel" placeholder="Enter your phone number"><br><br>
        <label for="">Address</label>
        <input type="text" placeholder="Your delivery address" > <br><br>
        <label for="">City/Area</label>
        <input type="text" placeholder="City or Area"><br><br>
        <label for="">Payement Method</label>
        <select name="" id="" aria-placeholder="Select Payement Method">
            <option value="">Card</option>
            <option value="">Cash</option>
            <option value="">Gift Card</option>
        </select> <br> <br>
        <button id="f5">PLACE ORDER</button> <br><br>
    </div>
    </div>
    <br><br>
    <div class="forms-container">
<div id="n6">
<h2>📩 <span id="h3">CONTACT US</span></h2>
<p id="b8">Send us your message and we'll reply as soon as possible.</p>
<form action="send_message.php" method="POST">
<label>Full Name</label>
<input type="text" name="fullname" placeholder="Enter your full name" required>
<br><br>
<label>Email</label>
<input type="email" name="email" placeholder="Enter your email" required>
<br><br>
<label>Subject</label>
<input type="text" name="subject" placeholder="Subject" required>
<br><br>
<label>Message</label>
<textarea name="message" rows="5" placeholder="Write your message..." required></textarea>
<br><br>
<button id="f5" type="submit">
SEND MESSAGE
</button>

</form>

</div>


<div id="n7">

<h2>⭐ <span id="h3">CUSTOMER REVIEW</span></h2>

<p id="b8">Tell us about your experience.</p>

<form action="add_review.php" method="POST">

<label>Rating</label>

<select id="s9" name="rating" required>
    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
    <option value="4">⭐⭐⭐⭐ Very Good</option>
    <option value="3">⭐⭐⭐ Good</option>
    <option value="2">⭐⭐ Fair</option>
    <option value="1">⭐ Poor</option>
</select>

<br><br>

<label>Your Review</label>

<textarea
name="comment"
placeholder="Write your review..."
rows="5"
required></textarea>

<br><br>

<button id="f5" type="submit">
    SUBMIT REVIEW
</button>

</form>

</div>
</div>

<section class="services">
    <div class="service-box">
        <i class="fa-solid fa-seedling"></i>
        <div>
            <h3>FRESH INGREDIENTS</h3>
            <p>We use the freshest ingredients.</p>
        </div>
    </div>
    <div class="service-box">
        <i class="fa-brands fa-pagelines"></i>
        <div>
            <h3>AUTHENTIC RECIPES</h3>
            <p>Our recipes come straight from Italy.</p>
        </div>
    </div>
    <div class="service-box">
        <i class="fa-solid fa-truck-fast"></i>
        <div>
            <h3>FAST DELIVERY</h3>
            <p>Quick and reliable delivery to your door.</p>
        </div>
    </div>
    <div class="service-box">
        <i class="fa-solid fa-shield-heart"></i>
        <div>
            <h3>BEST QUALITY</h3>
            <p>Premium quality in every dish we serve.</p>
        </div>
    </div>
</section>
<footer class="footer-section">
<div class="footer">
<div class="footer-box logo">
<h1>Bella <span id="j5">Italiano</span></h1>
<p>
Experience the true taste of Italy.
<br>
Good food, good wine, good times.
</p>
<div class="social">
<a href="#"><i class="fab fa-facebook-f"></i></a>
<a href="#"><i class="fab fa-instagram"></i></a>
<a href="#"><i class="fab fa-tiktok"></i></a>
<a href="#"><i class="fab fa-linkedin-in"></i></a>
</div>
</div>

<div class="footer-box">
<h2>QUICK LINKS</h2>
<a href="#">Home</a>
<a href="#OUR-MENU">Menu</a>
<a href="aboutme.html">About</a>
<a href="#n6">Reservation</a>
<a href="#n7">Delivery</a>
<a href="#">Contact</a>
</div>
<div class="footer-box">
<h2>OUR MENU</h2>
<a href="#pizza">Pizza</a>
<a href="#pasta">Pasta</a>
<a href="#starters">Starters</a>
<a href="#salads">Salads</a>
<a href="#desserts">Desserts</a>
<a href="#drinks">Drinks</a>
<a href="#specials">Specials</a>
</div>
<div class="footer-box">
<h2>CONTACT US</h2>
<p><i class="fa-solid fa-location-dot"></i>123 Via Roma, Rome, Italy</p>
<p><i class="fa-solid fa-phone"></i>+39 06 1234 5678</p>
<p><i class="fa-solid fa-envelope"></i>info@bella-italiano.it</p>
<p><i class="fa-regular fa-clock"></i>Mon-Sun : 11:00 AM - 11:00 PM</p>
</div>
<div class="footer-box">
<h2>NEWSLETTER</h2>
<p>Subscribe to get special offers and updates.</p>
<input type="email" placeholder="Your email">
<button>SUBSCRIBE</button>
</div>
</div>

<div class="copyright">
<p>© 2026 Bella Italiano. All rights reserved.</p>
<div class="italy"></div>
</div>
</footer>   
    </main>
    
</body>
</html>
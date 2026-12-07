<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style2.css">
    <title>About</title>
    <style>
        main{
    width: 100%;
}
header{
    width: 100%;
    height:300px;
    background-image:url(images/header\ reservation.png);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
h1{
    align-items: center;
    padding-left: 550px;
    font-size: 20px;
    margin-top: 10px;
}
#b1{

    margin-left: 520px;
    font-weight: bolder;
    font-size: larger;
}
.about{
    display: flex;
    align-items: center;
    gap: 60px;          
    padding: 60px;
}

.about-img img{
    width: 450px;
    border-radius: 20px;
}

.about-text{
    width: 50%;
    color: rgb(7, 7, 7);
}
.about-text h2{
    margin-bottom: 7px;
}
.about-text h4{
    margin-bottom: 7px;
}
.about-text p{
    margin-bottom: 7px;
}


@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html{
    scroll-behavior:smooth;
}
.video-box{
    position: relative;
    margin-top: 60px;
}

.video-box video{
    width:300px;
    height:500px;
    object-fit:cover;
    border-radius:15px;
    align-items: center;
    margin-left: 490px;
}

.play{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:80px;
    height:80px;
    background:#d62828;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    font-size:30px;
    cursor:pointer;
    transition:.3s;
}

.play:hover{
    transform:translate(-50%,-50%) scale(1.1);
}

.services{
    width:85%;
    margin:80px auto;
}

.services h2{
    text-align:center;
    font-size:42px;
    margin-bottom:50px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

.service{
    background:#fafafa;
    padding:40px 25px;
    border-radius:15px;
    text-align:center;
    transition:.4s;
}

.service:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 25px rgba(0,0,0,.1);
}

.service i{
    width:75px;
    height:75px;
    background:#d62828;
    color:#fff;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
    margin:auto;
}

.service h3{
    margin:20px 0;
}

.service p{
    color:#777;
}

/* =========================
         CHEFS
========================= */

.chef{
    padding:80px 8%;
    background:#fff7f6;
}

.chef h2{
    text-align:center;
    font-size:42px;
    margin-bottom:50px;
}

.chef-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}

.chef-card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 18px rgba(0,0,0,.08);
    transition:.4s;
}

.chef-card:hover{
    transform:translateY(-10px);
}
.chef-card img{
    display:block;
    width:100%;
    height:auto;
    aspect-ratio:3 / 4;
    object-fit:cover;
    object-position:top center;
}

.chef-card h3{
    text-align:center;
    margin-top:18px;
}

.chef-card p{
    color:#d62828;
    text-align:center;
    margin-bottom:15px;
}

.social{
    display:flex;
    justify-content:center;
    gap:18px;
    padding-bottom:20px;
}

.social i{
    width:40px;
    height:40px;
    background:#d62828;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    cursor:pointer;
    transition:.3s;
}

.social i:hover{
    background:#111;
}
.newsletter{
    width:85%;
    margin:90px auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:50px;
    flex-wrap:wrap;
}

.news-image img{
    width:320px;
}

.news-content{
    flex:1;
}

.news-content h2{
    font-size:40px;
    margin-bottom:15px;
}

.news-content p{
    color:#666;
    margin-bottom:30px;
}

.news-content form{
    display:flex;
}

.news-content input{
    flex:1;
    padding:15px;
    border:1px solid #ccc;
    border-radius:8px 0 0 8px;
    outline:none;
}

.news-content button{
    border:none;
    background:#d62828;
    color:white;
    padding:15px 35px;
    border-radius:0 8px 8px 0;
    cursor:pointer;
}

.news-content button:hover{
    background:#b51f1f;
}

/* =========================
        FOOTER
========================= */

footer{
    background:#111;
    color:white;
    padding:60px 8% 20px;
}

.footer{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:40px;
}

.footer h3{
    margin-bottom:18px;
}

.footer p{
    color:#ccc;
    margin-bottom:10px;
}

footer hr{
    margin:40px 0 20px;
    border:none;
    height:1px;
    background:#444;
}

.copy{
    text-align:center;
    color:#999;
}

/* =========================
          TABLET
========================= */
@media (max-width: 991px) {

    nav {
        text-align: center;
        padding: 20px 15px;
    }

    nav h1 {
        padding-left: 0;
        margin: 0 auto 10px;
        text-align: center;
    }

    #b1 {
        margin-left: 0;
        text-align: center;
    }

    .about {
        gap: 25px;
        padding: 40px 5%;
    }

    .about-img {
        width: 50%;
    }

    .about-img img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .about-text {
        width: 50%;
    }

    .about-text h2 {
        font-size: 35px;
    }

    .services h2,
    .chef h2,
    .news-content h2 {
        font-size: clamp(26px, 5vw, 34px);
        line-height: 1.3;
    }

    .newsletter {
        width: 100%;
        flex-direction: column;
        text-align: center;
        padding: 30px 20px;
        gap: 20px;
    }

    .news-image img {
        max-width: 100%;
    }

    .news-content {
        width: 100%;
    }

    .news-content form {
        flex-direction: column;
        gap: 12px;
    }

    .news-content input,
    .news-content button {
        width: 100%;
        min-height: 45px;
        border-radius: 8px;
    }

    .video-box video {
        display: block;
        margin: 0 auto;
    }
}

/* =========================
          MOBILE
========================= */
@media (max-width: 768px) {

    header {
        height: 220px;
        background-position: center;
    }

    nav {
        width: 100%;
        padding: 20px 15px;
        text-align: center;
    }

    nav h1 {
        padding: 0;
        margin: 0 0 8px;
        font-size: 24px;
        text-align: center;
    }

    #b1 {
        margin: 0;
        font-size: 16px;
        text-align: center;
    }

    .about {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        padding: 25px 18px;
        gap: 20px;
    }

    .about-img,
    .about-text {
        width: 100%;
    }

    .about-img img {
        display: block;
        width: 100%;
        height: auto;
        max-height: 380px;
        object-fit: cover;
        border-radius: 15px;
    }

    .about-text {
        text-align: center;
    }

    .about-text h2 {
        font-size: 32px;
    }

    .about-text h4 {
        font-size: 20px;
    }

    .about-text p {
        font-size: 15px;
        line-height: 1.6;
    }

    .about-text ul {
        display: inline-block;
        text-align: left;
    }

    .video-box {
        width: 100%;
        margin: 30px auto;
        display: flex;
        justify-content: center;
    }

    .video-box video {
        width: 85%;
        max-width: 300px;
        height: 450px;
        margin: 0 auto;
    }

    .play {
        width: 60px;
        height: 60px;
        font-size: 20px;
    }

    .services {
        width: 90%;
        margin: 50px auto;
    }

    .chef {
        padding: 50px 5%;
    }

    .news-image img {
        width: 100%;
        max-width: 320px;
    }

    footer {
        padding: 40px 6% 20px;
    }
}

/* =========================
        SMALL PHONES
========================= */
@media (max-width: 480px) {

    header {
        height: 190px;
    }

    nav h1 {
        font-size: 23px;
    }

    #b1 {
        font-size: 15px;
    }

    .about {
        padding: 20px 15px;
        gap: 20px;
    }

    .about-img img {
        max-height: 300px;
    }

    .about-text h2 {
        font-size: 28px;
    }

    .about-text h4 {
        font-size: 18px;
    }

    .about-text p {
        font-size: 14px;
    }

    .services h2,
    .chef h2,
    .news-content h2 {
        font-size: 24px;
    }

    .play {
        width: 50px;
        height: 50px;
        font-size: 18px;
    }

    .video-box video {
        height: 400px;
    }
}

    </style>
</head>


<body>
    <header>
     
    </header>
<nav>
        <h1>ABOUT US </h1>
    <p id="b1">Discover  our  Story</p>
    <br>

</nav>

    <section class="about">
    <div class="about-img">
        <img src="images/chef.jpg" alt="">
    </div>

    <div class="about-text">
        <h2>Bella Italiano</h2>
        <h4>Since 1998</h4>
        <p >
            Authentic Italian Cuisine, made with passion for excellence <br>
            
        </p>

        <ul>
            <li>Fresh ingredients</li>
            <li>Traditional recipes</li>
            <li>Professional chefs</li>
            <li>Cozy atmosphere</li>
        </ul>
    </div>
</section>
    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<div class="video-box">

    <video id="myVideo">
        <source src="images/video.mp4" type="video/mp4">
    </video>

    <div class="play" id="playBtn">
        <i class="fa-solid fa-play"></i>
    </div>

</div>
</div>

    </div>
<section class="services">

    <h2>What We Offer</h2>

    <div class="cards">

        <div class="service">

            <i class="fa-solid fa-seedling"></i>

            <h3>Fresh Ingredients</h3>

            <p>
                Daily fresh vegetables and premium Italian products.
            </p>

        </div>

        <div class="service">

            <i class="fa-solid fa-pizza-slice"></i>

            <h3>Authentic Pizza</h3>

            <p>
                Wood-fired pizzas made by experienced Italian chefs.
            </p>

        </div>

        <div class="service">

            <i class="fa-solid fa-wine-glass"></i>

            <h3>Italian Drinks</h3>

            <p>
                Enjoy traditional wines and refreshing beverages.
            </p>

        </div>

        <div class="service">

            <i class="fa-solid fa-utensils"></i>

            <h3>Fine Dining</h3>

            <p>
                Elegant atmosphere with exceptional customer service.
            </p>

        </div>

    </div>

</section>

<!-- ================= CHEFS ================= -->

<section class="chef">

    <h2>Our Master Chefs</h2>

    <div class="chef-container">

        <div class="chef-card">

            <img src="images/chef1.jpg">

            <h3>Marco Rossi</h3>

            <p>Executive Chef</p>

            <div class="social">

                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>

            </div>

        </div>

        <div class="chef-card">

            <img src="images/chef2.jpg">

            <h3>Luca Bianchi</h3>

            <p>Pizza Chef</p>

            <div class="social">

                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>

            </div>

        </div>

        <div class="chef-card">

            <img src="images/chef3.jpg">

            <h3>Sofia Romano</h3>

            <p>Pasta Chef</p>

            <div class="social">

                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>

            </div>

        </div>

        <div class="chef-card">

            <img src="images/chef4.webp">

            <h3>Giulia Moretti</h3>

            <p>Pastry Chef</p>

            <div class="social">

                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>

            </div>

        </div>

    </div>

</section>

<!-- ================= NEWSLETTER ================= -->

<section class="newsletter">

    <div class="news-image">

        <img src="images/newsletter.png">

    </div>

    <div class="news-content">

        <h2>Newsletter</h2>

        <p>

            Subscribe to receive our latest promotions,
            delicious recipes and special events.

        </p>

        <form>

            <input type="email" placeholder="Enter your email">

            <button>Subscribe</button>

        </form>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer">

        <div>

            <h3>Bella Italiano</h3>

            <p>
                Authentic Italian taste with passion and tradition.
            </p>

        </div>

        <div>

            <h3>Quick Links</h3>

            <p>Home</p>

            <p>About</p>

            <p>Menu</p>

            <p>Contact</p>

        </div>

        <div>

            <h3>Opening Hours</h3>

            <p>Mon - Fri : 10:00 - 22:00</p>

            <p>Saturday : 09:00 - 23:00</p>

            <p>Sunday : 11:00 - 21:00</p>

        </div>

        <div>

            <h3>Contact</h3>

            <p>📍 Bella Italiano Restaurant</p>

            <p>📞 +39 06 1234 5678</p>

            <p>✉ info@bella-italiano.it</p>

        </div>

    </div>

    <hr>

    <p class="copy">

        © 2026 Bella Italiano | All Rights Reserved.

    </p>

</footer>
<script>
const video = document.getElementById("myVideo");
const playBtn = document.getElementById("playBtn");

playBtn.addEventListener("click", async () => {
    try {
        await video.play();
    } catch (error) {
        console.error("Video error:", error);
    }
});

// clic 3la video = pause
video.addEventListener("click", () => video.pause());

video.addEventListener("play", () => {
    playBtn.style.display = "none";
});

video.addEventListener("pause", () => {
    playBtn.style.display = "flex";
});

video.addEventListener("ended", () => {
    playBtn.style.display = "flex";
});
</script>
</body>
</html>
   

</body>
</html>
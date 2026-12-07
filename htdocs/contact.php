<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=home" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Great+Vibes&family=Lavishly+Yours&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Puritan:ital,wght@0,400;0,700;1,400;1,700&display=swap');

  :root{
    --bg-dark:#141110;
    --bg-hero:#1c1815;
    --bg-olive:#3f3d22;
    --red:#b7392f;
    --red-dark:#9c2f26;
    --orange:#d97a2c;
    --green:#7a8c3a;
    --cream:#f3ede4;
    --muted:#b8b0a6;
    --border:#3a352f;
    --input-bg:#2a2622;
  }

  *{margin:0;padding:0;box-sizing:border-box;}

  body{
    font-family:'Poppins', sans-serif;
    background:var(--bg-dark);
    color:var(--cream);
    line-height:1.6;
  }

  a{text-decoration:none;color:inherit;}
  ul{list-style:none;}
  input, textarea{font-family:inherit;}

  .container{
    max-width:1180px;
    margin:0 auto;
    padding:0 40px;
  }
  header{
    position:relative;
    z-index:10;
  }
  .navbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:28px 40px;
    max-width:1180px;
    margin:0 auto;
  }

  .logo{
    font-weight:800;
    font-size:22px;
    line-height:1.15;
    letter-spacing:1px;
  }
  .logo .line1{color:#fff;font-family:Great Vibes;}
  .logo .line2{color:#fff; font-family:Cormorant Garamond;}
  .logo .leaf{color:var(--green); font-size:14px; margin-left:4px;}

  .nav-links{
    display:flex;
    gap:38px;
  }
  .nav-links a{
    font-size:13px;
    font-weight:600;
    letter-spacing:1px;
    color:#efe9df;
    text-transform:uppercase;
    transition:color .2s;
  }
  .nav-links a.active,
  .nav-links a:hover{color:var(--red);}

  .book-btn{
    display:flex;
    align-items:center;
    gap: 8px;
    border:1px solid var(--orange);
    color:var(--orange);
    font-size:12px;
    font-weight:700;
    letter-spacing:1px;
    padding:12px 22px;
    border-radius:4px;
    text-transform:uppercase;
    transition:.2s;
  }
  .book-btn:hover{background:var(--orange); color:#141110;}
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
    margin-top: -15px;
}

  .hero{
    position:relative;
    background:
      linear-gradient(180deg, rgba(10,8,7,.55) 0%, rgba(10,8,7,.85) 100%),
      url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1600&auto=format&fit=crop')
      center/cover no-repeat;
    padding:60px 40px 90px;
    text-align:center;
  }

  .hero-eyebrow{
    font-family:'Dancing Script', cursive;
    font-size:26px;
    color:var(--red);
    margin-bottom:6px;
  }

  .hero h1{
    font-size:56px;
    font-weight:800;
    letter-spacing:2px;
    color:#fff;
  }
  .hero h1 span{color:var(--red);}

  .hero-divider{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:14px;
    margin:22px auto;
    width:220px;
  }
  .hero-divider .line{flex:1; height:1px; background:var(--orange); opacity:.6;}
  .hero-divider i{color:var(--green); font-size:14px;}

  .hero-sub{
    font-size:13px;
    letter-spacing:3px;
    color:#d9d2c7;
    text-transform:uppercase;
  }

  .contact-section{
    padding:80px 40px;
    border-bottom:1px solid var(--border);
  }
  .contact-grid{
    max-width:1180px;
    margin:0 auto;
    display:grid;
    grid-template-columns:320px 1fr;
    gap:70px;
  }
  .contact-info{
    position:relative;
    padding-right:40px;
  }
  .contact-info::after{
    content:"";
    position:absolute;
    top:0; right:0;
    width:1px; height:100%;
    background:var(--border);
  }

  .info-item{
    display:flex;
    align-items:flex-start;
    gap:18px;
    margin-bottom:38px;
  }

  .icon-circle{
    width:52px; height:52px;
    border-radius:50%;
    flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
    color:#fff;
    font-size:18px;
  }
  .icon-circle.red{background:var(--red);}
  .icon-circle.orange{background:var(--orange);}
  .icon-circle.green{background:var(--green);}

  .info-item h4{
    font-size:13px;
    letter-spacing:1px;
    margin-bottom:6px;
    text-transform:uppercase;
  }
  .info-item.email h4{color:var(--red);}
  .info-item.phone h4{color:var(--orange);}
  .info-item.visit h4{color:var(--green);}

  .info-item p{
    font-size:14px;
    color:var(--muted);
  }

  .follow-us{margin-top:50px;}
  .follow-us h5{
    color:var(--red);
    font-size:13px;
    letter-spacing:1px;
    text-transform:uppercase;
    margin-bottom:16px;
  }
  .social-icons{display:flex; gap:12px;}
  .social-icons a{
    width:38px; height:38px;
    border:1px solid #4a453d;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:14px;
    color:#efe9df;
    transition:.2s;
  }
  .social-icons a:hover{
    background:var(--red);
    border-color:var(--red);
  }

  .contact-form h2{
    font-size:30px;
    font-weight:700;
    margin-bottom:14px;
  }
  .contact-form h2 .work{color:var(--green);}

  .title-underline{
    width:60px; height:3px;
    background:var(--red);
    margin-bottom:34px;
  }

  .form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:24px;
    margin-bottom:20px;
  }

  .form-group{display:flex; flex-direction:column; gap:8px;}
  .form-group.full{grid-column:1 / -1;}

  .form-group label{
    font-size:13px;
    color:#d9d2c7;
  }

  .form-group input,
  .form-group textarea{
    background:var(--input-bg);
    border:1px solid var(--border);
    border-radius:5px;
    padding:14px 16px;
    color:#efe9df;
    font-size:13px;
    outline:none;
    transition:border-color .2s;
  }
  .form-group input::placeholder,
  .form-group textarea::placeholder{color:#786f65;}
  .form-group input:focus,
  .form-group textarea:focus{border-color:var(--orange);}

  .form-group textarea{
    resize:vertical;
    min-height:110px;
  }

  .form-group input[type="date"]{
    color-scheme:dark;
  }

  .submit-btn{
    width:100%;
    margin-top:10px;
    background:var(--red);
    color:#fff;
    border:none;
    border-radius:5px;
    padding:18px;
    font-size:13px;
    font-weight:700;
    letter-spacing:1px;
    text-transform:uppercase;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    transition:background .2s;
  }
  .submit-btn:hover{background:var(--red-dark);}

  .testimonials{
    background:var(--bg-olive);
    padding:80px 40px;
    text-align:center;
  }
  .testimonials .eyebrow{
    font-family:'Dancing Script', cursive;
    font-size:22px;
    color:var(--red);
    margin-bottom:4px;
  }
  .testimonials h2{
    font-size:32px;
    font-weight:700;
    color:#fff;
    margin-bottom:20px;
  }
  .testimonials h2 span{color:var(--orange);}

  .testimonials .hero-divider{margin-bottom:50px;}

  .testimonial-grid{
    max-width:1100px;
    margin:0 auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    text-align:left;
  }

  .testimonial-card{position:relative; padding-left:10px;}
  .testimonial-card i.fa-quote-left{
    color:var(--red);
    font-size:26px;
    margin-bottom:14px;
    display:block;
  }
  .testimonial-card p{
    font-size:14.5px;
    color:#e6e1d6;
    margin-bottom:22px;
  }
  .testimonial-author{
    display:flex;
    align-items:center;
    gap:14px;
  }
  .testimonial-author img{
    width:46px; height:46px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid var(--orange);
  }
  .testimonial-author strong{
    color:var(--orange);
    font-size:13px;
    letter-spacing:.5px;
    text-transform:uppercase;
  }
  .testimonial-author span{
    color:var(--muted);
    font-size:12.5px;
    margin-left:6px;
  }

 
  .logo-strip{
    padding:46px 40px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:70px;
    flex-wrap:wrap;
    border-bottom:1px solid var(--border);
  }
  .logo-strip .brand{
    display:flex;
    align-items:center;
    gap:10px;
    color:#cfc9be;
    font-weight:700;
    font-size:14px;
    letter-spacing:.5px;
    opacity:.75;
  }
  .logo-strip .brand i{font-size:18px;}
  .stats{
    padding:70px 40px;
    display:flex;
    justify-content:center;
    gap:150px;
    flex-wrap:wrap;
  }
  .stat{
    text-align:center;
  }
  .stat .stat-icon{
    width:56px; height:56px;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    color:#fff;
    font-size:20px;
    margin:0 auto 16px;
  }
  .stat:nth-child(1) .stat-icon{background:var(--red);}
  .stat:nth-child(2) .stat-icon{background:var(--orange);}
  .stat:nth-child(3) .stat-icon{background:var(--green);}
  .stat:nth-child(4) .stat-icon{background:var(--red);}

  .stat .num{
    font-size:30px;
    font-weight:800;
    color:#fff;
  }
  .stat .label{
    font-size:11.5px;
    letter-spacing:1.5px;
    color:var(--muted);
    text-transform:uppercase;
    margin-top:4px;
  }

  @media (max-width:980px){
    .contact-grid{grid-template-columns:1fr;}
    .contact-info{padding-right:0; padding-bottom:40px;}
    .contact-info::after{width:100%; height:1px; top:auto; bottom:0;}
    .testimonial-grid{grid-template-columns:1fr;}
    .stats{gap:60px;}
  }

  @media (max-width:768px){
    .navbar{flex-direction:column; gap:18px;}
    .nav-links{flex-wrap:wrap; justify-content:center; gap:18px;}
    .hero h1{font-size:36px;}
    .form-row{grid-template-columns:1fr;}
    .logo-strip{gap:34px;}
    .stats{gap:40px;}
  }

</style>

<link rel="stylesheet" href="/css/responsive.css">
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">
      <div class="line1">Bella</div>
      <p class="line2">Italiano</p><br>
      <div class="italy"></div>

      
    </div>
    <nav class="nav-links">
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="index.php#OUR-MENU">Menu</a>
      <a href="#" class="active">Contact</a>
    </nav>
    <a href="index.php#n6" class="book-btn">
    <i class="fa-regular fa-calendar-check"></i>
    Book a Table
</a>
  </div>
</header>

<section class="hero">
  <div class="hero-eyebrow">Get In Touch</div>
  <h1>CONTACT <span>US</span></h1>
  <div class="hero-divider">
    <span class="line"></span>
    <i class="fa-solid fa-seedling"></i>
    <span class="line"></span>
  </div>
  <div class="hero-sub">We'd Love To Hear What You Think</div>
</section>

<section class="contact-section">
  <div class="contact-grid">

    <div class="contact-info">
      <div class="info-item email">
        <div class="icon-circle red"><i class="fa-solid fa-envelope"></i></div>
        <div>
          <h4>Email Us</h4>
          <p>info@bella-italiano.it</p>
        </div>
      </div>

      <div class="info-item phone">
        <div class="icon-circle orange"><i class="fa-solid fa-phone"></i></div>
        <div>
          <h4>Phone Us</h4>
          <p>+39 06 1234 5678</p>
        </div>
      </div>

      <div class="info-item visit">
        <div class="icon-circle green"><i class="fa-solid fa-location-dot"></i></div>
        <div>
          <h4>Visit Us</h4>
          <p>info@bella-italiano.it</p>
        </div>
      </div>

      <div class="follow-us">
        <h5>Follow Us</h5>
        <div class="social-icons">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>
    </div>

    <div class="contact-form">
      <h2>Let's <span class="work">Work</span> Together</h2>
      <div class="title-underline"></div>

      
<form action="send_message.php" method="POST">

    <div class="form-row">
        <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="first_name"
                   placeholder="Your first name" required>
        </div>

        <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="last_name"
                   placeholder="Your last name" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email"
                   placeholder="Your email" required>
        </div>

        <div class="form-group">
            <label>Phone Number *</label>
            <input type="tel" name="phone"
                   placeholder="Your phone" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Location *</label>
            <input type="text" name="location"
                   placeholder="Your location" required>
        </div>

        <div class="form-group">
            <label>Date *</label>
            <input type="date" name="date" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group full">
            <label>Subject *</label>
            <input type="text" name="subject"
                   placeholder="How can we help you?" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group full">
            <label>Details *</label>
            <textarea name="message"
                      placeholder="Write your message here..."
                      required></textarea>
        </div>
    </div>

    <button type="submit" name="send" class="submit-btn">
        Submit Message
        <i class="fa-solid fa-paper-plane"></i>
    </button>

</form>

    </div>
  </div>
</section>

<section class="testimonials">
  <div class="eyebrow">Testimonials</div>
  <h2>WHAT OUR <span>CLIENTS</span> SAY</h2>
  <div class="hero-divider">
    <span class="line"></span>
    <i class="fa-solid fa-seedling"></i>
    <span class="line"></span>
  </div>

  <div class="testimonial-grid">
    <div class="testimonial-card">
      <i class="fa-solid fa-quote-left"></i>
      <p>Morbi leo risus, porta ac consectetur ac, vestibulum at eros. Duis mollis, est non commodo luctus, nisi erat porttitor ligula, eget lacinia odio sem nec elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam.</p>
      <div class="testimonial-author">
        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="George Atkinson">
        <div><strong>George Atkinson</strong><span>– Envato</span></div>
      </div>
    </div>

    <div class="testimonial-card">
      <i class="fa-solid fa-quote-left"></i>
      <p>Cras mattis consectetur purus sit amet fermentum. Integer posuere erat a ante venenatis dapibus posuere velit aliquet. Etiam porta sem malesuada magna mollis euismod. Integer posuere erat a ante venenatis dapibus posuere velit aliquet.</p>
      <div class="testimonial-author">
        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Mollie Hope">
        <div><strong>Mollie Hope</strong><span>– Flickr</span></div>
      </div>
    </div>
  </div>
</section>

<section class="logo-strip">
  <div class="brand"><i class="fa-solid fa-house"></i> Bandung House</div>
  <div class="brand"><i class="fa-solid fa-record-vinyl"></i> Nick &amp; Joan</div>
  <div class="brand"><i class="fa-solid fa-moon"></i> Hudston Smith</div>
  <div class="brand"><i class="fa-solid fa-sun"></i> Blake Star</div>
  <div class="brand"><i class="fa-solid fa-bicycle"></i> Canberas Bikes</div>
  <div class="brand"><i class="fa-solid fa-bars"></i> Paul Design</div>
</section>

<section class="stats">
  <div class="stat">
    <div class="stat-icon"><i class="fa-solid fa-user"></i></div>
    <div class="num">10+</div>
    <div class="label">Years Experience</div>
  </div>
  <div class="stat">
    <div class="stat-icon">	&#xf80f;</div>
    <div class="num">23+</div>
    <div class="label">Master Chefs</div>
  </div>
  <div class="stat">
    <div class="stat-icon"><i class="fa-solid fa-utensils"></i></div>
    <div class="num">97+</div>
    <div class="label">Delicious Dishes</div>
  </div>
  <div class="stat">
    <div class="stat-icon"><i class="fa-regular fa-calendar"></i></div>
    <div class="num">25k+</div>
    <div class="label">Happy Customers</div>
  </div>
</section>

</body>
</html>
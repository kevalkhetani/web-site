<?php
session_start();

/* ===============================
   DATABASE CONNECTION
================================ */
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed");
}

/* ===============================
   FORM SUBMIT - INSERT DATA
================================ */
$success = "";
if(isset($_POST['send_message'])){
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $insert = "INSERT INTO contact_us (your_name, your_email, subject, your_message)
               VALUES ('$name','$email','$subject','$message')";

    if(mysqli_query($conn,$insert)){
        $success = "Thank you! Your message has been sent successfully.";
    }
}

/* ===============================
   CART SESSION + COUNT
================================ */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
$cart_count = 0;
foreach($_SESSION['cart'] as $item){
    $cart_count += $item['qty'] ?? 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Online Grocery Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f8fafc}


/* NAVBAR */
.navbar{background:linear-gradient(90deg,#198754,#16a34a);padding:14px 0;}
.navbar-brand img{height:50px;}
.nav-link{color:#fff!important;font-weight:600;}
.cart-icon{position:relative;color:white;font-size:22px;}
.cart-count{position:absolute;top:-6px;right:-10px;background:#dc3545;color:white;font-size:12px;padding:2px 6px;border-radius:50%;}

/* HERO */
.contact-hero{
  background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
  url('images/bg.jpg') center/cover no-repeat;
  color:white;padding:80px 0;text-align:center;
}
.contact-hero h1{font-size:42px;font-weight:700}

/* CONTACT SECTION */
.contact-box{
  background:white;border-radius:16px;
  box-shadow:0 15px 35px rgba(0,0,0,.1);
  padding:40px;margin-top:-80px;position:relative;z-index:2;
}

.info-card{
  background:#f1fdf6;border-radius:14px;padding:25px;height:100%;
  border:1px solid #d1fae5;
}
.info-card i{font-size:28px;color:#198754;margin-bottom:10px}
.info-card h5{font-weight:700;margin-bottom:8px}

.form-control{border-radius:10px;padding:12px}
.form-control:focus{border-color:#198754;box-shadow:0 0 0 .15rem rgba(25,135,84,.25)}

.btn-send{
  background:#198754;color:white;font-weight:600;
  padding:12px;border-radius:10px
}
.btn-send:hover{background:#146c43}
</style>
</head>

<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark shadow">
<div class="container">

<a href="index2.php" class="navbar-brand"><img src="Untitled.jpg"></a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="mainMenu">

<ul class="navbar-nav mx-auto gap-lg-3">
<li class="nav-item"><a class="nav-link" href="index2.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="category.php">Shop</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
<li class="nav-item"><a class="nav-link" href="contactus.php">Contact Us</a></li>
</ul>

<div class="d-flex align-items-center gap-3">
<?php if(isset($_SESSION['user'])): ?>
<div class="dropdown">
<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
<i class="bi bi-person-circle"></i> <?= $_SESSION['user'] ?>
</a>
<ul class="dropdown-menu dropdown-menu-end">
<li><a class="dropdown-item" href="login.php?logout=1">Logout</a></li>
</ul>
</div>
<?php else: ?>
<a href="login.php" class="nav-link"><i class="bi bi-person-circle"></i> Login</a>
<?php endif; ?>

<a href="cart.php" class="cart-icon">
    <i class="bi bi-cart-fill"></i>
</a>

</div>

</div>
</div>
</nav>

<!-- HERO -->
<section class="contact-hero">
<div class="container">
<h1>Get In Touch With Us</h1>
<p class="mb-0">We are here to help you with orders, delivery and support</p>
</div>
</section>

<!-- CONTACT CONTENT -->
<section class="container pb-5">
<div class="contact-box">

<div class="row g-4 mb-4">
<div class="col-md-4">
<div class="info-card text-center">
<i class="bi bi-geo-alt-fill"></i>
<h5>Our Location</h5>
<p>Ahmedabad, Gujarat</p>
</div>
</div>

<div class="col-md-4">
<div class="info-card text-center">
<i class="bi bi-telephone-fill"></i>
<h5>Call Us</h5>
<p>+91 98765 43210</p>
</div>
</div>

<div class="col-md-4">
<div class="info-card text-center">
<i class="bi bi-envelope-fill"></i>
<h5>Email</h5>
<p>support@onlinegrocery.com</p>
</div>
</div>
</div>

<div class="row">
<div class="col-lg-8 mx-auto">

<h4 class="text-center mb-4 fw-bold">Send Us a Message</h4>

<?php if($success): ?>
<div class="alert alert-success text-center"><?= $success ?></div>
<?php endif; ?>

<form method="POST">
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Your Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6">
<label class="form-label">Your Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-12">
<label class="form-label">Subject</label>
<input type="text" name="subject" class="form-control" required>
</div>

<div class="col-12">
<label class="form-label">Message</label>
<textarea name="message" rows="5" class="form-control" required></textarea>
</div>

<div class="col-12 text-center">
<button class="btn btn-send px-5" name="send_message">Send Message</button>
</div>
</div>
</form>

</div>
</div>
</div>
</section>

<style>
    /* ================= FOOTER ================= */
.footer {
  background-color: #0f172a; /* Dark professional navy */
  color: #cbd5e1;
  font-size: 15px;
  padding-top: 60px;
}

.footer-logo {
  max-width: 180px;
}

.footer-text {
  line-height: 1.7;
  color: #94a3b8;
}

.footer-title {
  color: #ffffff;
  margin-bottom: 15px;
  font-size: 18px;
  position: relative;
}

.footer-title::after {
  content: "";
  width: 40px;
  height: 2px;
  background: #22c55e;
  position: absolute;
  bottom: -6px;
  left: 0;
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 10px;
}

.footer-links a {
  text-decoration: none;
  color: #94a3b8;
  transition: all 0.3s ease;
}

.footer-links a:hover {
  color: #22c55e;
  padding-left: 5px;
}

.footer-social a {
  display: inline-block;
  margin-right: 12px;
  color: #cbd5e1;
  font-size: 18px;
  transition: 0.3s;
}

.footer-social a:hover {
  color: #22c55e;
  transform: translateY(-2px);
}

.footer-divider {
  border-color: #1e293b;
  margin: 30px 0 15px;
}

.footer-bottom {
  font-size: 14px;
  color: #94a3b8;
}

</style>

<!-- ================= FOOTER ================= -->
<footer class="footer mt-5">
  <div class="container py-5">

    <div class="row gy-4">

      <!-- ABOUT -->
      <div class="col-lg-4 col-md-6">
        <img src="Untitled.jpg"  alt="Online Grocery Store" class="footer-logo mb-3">

        <p class="footer-text">
          Fresh vegetables, fruits, and daily essentials delivered straight to your doorstep.
          Quality you can trust, service you’ll love.
        </p>
      </div>

     <!-- QUICK LINKS -->
  <div class="col-lg-2 col-md-6">
    <h5 class="footer-title">Quick Links</h5>
    <ul class="footer-links">
      <li><a href="index2.php">Home</a></li>
      <li><a href="category.php">Shop</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="cart.php">Cart</a></li>
    </ul>
  </div>

  
  <!-- CONTACT US -->
  <div class="col-lg-3 col-md-6">
    <h5 class="footer-title">Contact Us</h5>
    <ul class="footer-links">
      <li>
        <a href="Contactus.php">
          Ahmedabad, Gujarat<br>
          +91 98765 43210<br>
          support@onlinegrocery.com
        </a>
      </li>
    </ul>
  </div>

  <!-- ABOUT US -->
  <div class="col-lg-3 col-md-6">
    <h5 class="footer-title">About Us</h5>
    <ul class="footer-links">
      <li>
        <a href="about.php">
          Fresh vegetables, fruits, and daily 
          essentials delivered straight to your doorstep.
          Quality you can trust, service you’ll love.
        </a>
      </li>
    </ul>
  </div>



    </div>
    <div class="footer-social">
          <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
          <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

    <hr class="footer-divider">

    <div class="footer-bottom text-center">
      © <?= date('Y') ?> <strong>Online Grocery Store</strong>. All Rights Reserved.
    </div>

  </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

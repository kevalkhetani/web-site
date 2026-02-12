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
   CART SESSION + COUNT
================================ */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f8fafc;
    color:#1f2933;
}

/* ===== HEADER ===== */
.main-header{
    background:linear-gradient(90deg,#198754,#16a34a);
    position:sticky;top:0;z-index:1000;
    box-shadow:0 6px 18px rgba(0,0,0,.12);
}
.navbar{padding:14px 0;}
.navbar-brand img{height:50px;}
.nav-link{color:white!important;font-weight:600}
.nav-link:hover{color:#d1fae5!important}
.cart-icon{position:relative;color:white;font-size:22px}
.cart-count{
    position:absolute;top:-6px;right:-10px;
    background:#dc3545;color:white;font-size:12px;
    padding:2px 6px;border-radius:50%;
}

/* ===== HERO ===== */
.about-hero{
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),url('images/bg.jpg') center/cover no-repeat;
    height:380px;
    display:flex;align-items:center;justify-content:center;
}
.about-hero h1{
    color:#fff;font-weight:800;font-size:3rem;
}

/* ===== TITLES ===== */
.section-title{
    font-weight:800;
    margin-bottom:20px;
    position:relative;
}
.section-title:after{
    content:"";
    width:60px;height:4px;
    background:#16a34a;
    display:block;margin-top:8px;
}

/* ===== CONTENT CARDS ===== */
.content-card{
    background:white;
    border-radius:18px;
    padding:35px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* ===== VALUE BOX ===== */
.info-box{
    background:white;
    border-radius:18px;
    padding:30px;
    height:100%;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}
.info-box:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}
.info-box i{
    font-size:42px;
    color:#16a34a;
    margin-bottom:15px;
}
</style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="main-header">
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a href="index2.php" class="navbar-brand">
<img src="Untitled.jpg">
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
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
</header>

<!-- ===== HERO ===== -->
<div class="about-hero">
<h1>About Our Store</h1>
</div>

<!-- ===== WHO WE ARE ===== -->
<div class="container my-5">
<div class="content-card">
<div class="row align-items-center g-5">
<div class="col-md-6">
<h2 class="section-title">Who We Are</h2>
<p><strong>FRESHCART & CO.</strong> is an online grocery store dedicated to bringing convenience, quality, and freshness straight to your doorstep. We understand that modern life is busy, so we offer a seamless e-commerce platform that allows you to shop for all your household essentials, from fresh produce to pantry staples, anytime and from anywhere. We pride ourselves on our reliable service, secure payment systems, and dedicated customer support, ensuring a smooth and satisfactory shopping experience every time.</p>
<p>We focus on quality, affordability, and fast delivery to make everyday shopping simple and stress-free.</p>
</div>
<div class="col-md-6 text-center">
<img src="images/onl.jpg" class="img-fluid rounded shadow">
</div>
</div>
</div>
</div>

<!-- ===== OUR STORY ===== -->
<div class="container my-5">
<div class="content-card">
<div class="row align-items-center g-5">
<div class="col-md-6 text-center">
<img src="onl.avif" class="img-fluid rounded shadow">
</div>
<div class="col-md-6">
<h2 class="section-title">Our Story</h2>
<p>Founded with a vision to modernize grocery shopping, our platform connects trusted suppliers with households through technology and efficient logistics.</p>
<p>Today, we proudly serve thousands of customers with reliable service and premium quality products.</p>
</div>
</div>
</div>
</div>

<!-- ===== VALUES ===== -->
<div class="container my-5">
<h2 class="text-center section-title">Our Core Values</h2>
<div class="row g-4 text-center mt-3">

<div class="col-md-4">
<div class="info-box">
<i class="bi bi-heart-fill"></i>
<h5>Customer First</h5>
<p>Your satisfaction drives everything we do.</p>
</div>
</div>

<div class="col-md-4">
<div class="info-box">
<i class="bi bi-award-fill"></i>
<h5>Quality Assurance</h5>
<p>Only the best products reach your home.</p>
</div>
</div>

<div class="col-md-4">
<div class="info-box">
<i class="bi bi-globe"></i>
<h5>Sustainability</h5>
<p>Supporting local suppliers</p>
</div>
</div>

</div>
</div>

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

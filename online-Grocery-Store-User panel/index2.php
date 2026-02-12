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
   FETCH CATEGORIES
================================ */
$categories = [];
$sql = "SELECT category_name 
        FROM category_detail 
        ORDER BY category_name ASC";
$result = mysqli_query($conn,$sql);
while($row = mysqli_fetch_assoc($result)){
    $categories[] = $row['category_name'];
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
<title>Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    font-family:"Inter","Segoe UI",sans-serif;
    background:#f8f9fa;
}

/* ================= HEADER ================= */
/* ================= PRO HEADER (SAME AS CATEGORY PAGE) ================= */

.main-header{
    background:linear-gradient(90deg,#198754,#16a34a);
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:0 6px 18px rgba(0,0,0,0.12);
}

.navbar{
    padding:14px 0;
}

.navbar-brand img{
    height:50px;
}

.nav-link{
    color:#ffffff !important;
    font-weight:600;
    transition:0.3s;
}

.nav-link:hover{
    color:#d1fae5 !important;
}

/* CART */
.cart-icon{
    position:relative;
    color:white;
    font-size:22px;
    transition:0.3s;
}

.cart-icon:hover{
    color:#d1fae5;
}

.cart-count{
    position:absolute;
    top:-6px;
    right:-10px;
    background:#dc3545;
    color:white;
    font-size:12px;
    padding:2px 6px;
    border-radius:50%;
    font-weight:bold;
}


.nav-link:hover{
    color:#ffeaa7 !important;
}

.cart-icon{
    position:relative;
    color:white;
    font-size:22px;
}

.cart-count{
    position:absolute;
    top:-6px;
    right:-10px;
    background:#dc3545;
    color:white;
    font-size:12px;
    padding:2px 6px;
    border-radius:50%;
}

/* ================= HERO ================= */
.hero{
    background:url('images/bg.jpg') center/cover no-repeat;
    height:450px;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
}

.hero::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.55);
}

.hero-content{
    position:relative;
    color:white;
    text-align:center;
}

.hero-content h1{
    font-size:42px;
    font-weight:800;
}

.hero-content p{
    font-size:18px;
    opacity:0.9;
}

/* ================= FEATURES ================= */
.section-title{
    font-weight:700;
    margin-bottom:35px;
}

.list-box{
    background:white;
    padding:30px 20px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:0.3s;
}

.list-box:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

/* ================= FOOTER ================= */
.footer{
    background:#157347;
    color:white;
    padding:50px 0 20px;
}

.footer h5{
    font-weight:700;
    margin-bottom:15px;
}

.footer a{
    color:white;
    font-size:14px;
    opacity:0.9;
    text-decoration:none;
    display:block;
    margin-bottom:8px;
}

.footer a:hover{
    opacity:1;
    color:#ffeaa7;
}

.footer-bottom{
    border-top:1px solid rgba(255,255,255,0.3);
    margin-top:30px;
    padding-top:15px;
    text-align:center;
    font-size:14px;
}
</style>
</head>

<body>

<!-- ================= HEADER ================= -->
<header class="main-header shadow-sm">
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a href="index2.php" class="navbar-brand">
<img src="Untitled.jpg" alt="Grocery Store Logo">
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="mainMenu">
<ul class="navbar-nav mx-auto gap-lg-3">
<li class="nav-item"><a class="nav-link" href="index2.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="category.php">Shop</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
<li class="nav-item"><a class="nav-link" href="Contactus.php">Contact Us</a></li>
</ul>

<!-- USER & CART -->
<div class="d-flex align-items-center gap-3 ms-auto">

<?php if(isset($_SESSION['user'])): ?>
<div class="dropdown">
<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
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



<style>
  /* ====== WHY CHOOSE US ====== */
.feature-card {
  background: rgba(255,255,255,0.9);
  border-radius: 18px;
  padding: 35px 25px;
  transition: all 0.35s ease;
  border: 1px solid rgba(0,0,0,0.05);
  position: relative;
  overflow: hidden;
}

.feature-card::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, #28a745, #7be495);
  opacity: 0;
  transition: 0.35s;
  z-index: 0;
}

.feature-card:hover::before {
  opacity: 0.08;
}

.feature-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 45px rgba(0,0,0,0.12);
}

.feature-card * {
  position: relative;
  z-index: 1;
}

.icon-circle {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  background: linear-gradient(135deg, #28a745, #7be495);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: auto;
  color: white;
}

/* ====== ABOUT IMAGE EFFECT ====== */
.about-img {
  border-radius: 25px;
  transition: 0.4s;
}

.about-img:hover {
  transform: scale(1.04);
}

/* ====== STATS ====== */
.stats-box {
  border-radius: 20px;
  padding: 35px 15px;
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(10px);
  transition: 0.3s;
}

.stats-box:hover {
  transform: translateY(-8px);
  background: rgba(255,255,255,0.18);
}

</style>
<!-- ================= HERO ================= -->
<div class="hero">
<div class="hero-content">
<h1>Fresh Groceries Delivered</h1>
<p>Quality products at your doorstep</p>
<a href="category.php" class="btn btn-warning btn-lg mt-3">Shop Now</a>
</div>
</div>
<!-- ================= WHY CHOOSE US ================= -->
<section class="py-5 bg-light">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="fw-bold">Why Choose Us</h2>
      <p class="text-muted">Delivering quality groceries with trust & convenience</p>
    </div>

    <div class="row g-4 text-center">

      <div class="col-md-4">
        <div class="feature-card h-100">
          <div class="icon-circle mb-3">
            <i class="bi bi-truck fs-3"></i>
          </div>
          <h5 class="fw-semibold">Free & Fast Delivery</h5>
          <p class="text-muted mb-0">
            Quick doorstep delivery on all orders above ₹999
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card h-100">
          <div class="icon-circle mb-3">
            <i class="bi bi-headset fs-3"></i>
          </div>
          <h5 class="fw-semibold">24/7 Customer Support</h5>
          <p class="text-muted mb-0">
            Dedicated support team available anytime
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card h-100">
          <div class="icon-circle mb-3">
            <i class="bi bi-arrow-repeat fs-3"></i>
          </div>
          <h5 class="fw-semibold">Easy Returns</h5>
          <p class="text-muted mb-0">
            Simple refund & replacement policy
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ================= ABOUT ================= -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- CONTENT -->
      <div class="col-md-6">
        <span class="badge bg-success mb-2">Trusted Grocery Partner</span>

        <h2 class="fw-bold mb-3">
          Fresh & Reliable Online Grocery Store
        </h2>

        <p class="text-muted">
          We deliver hand-picked farm-fresh vegetables, fruits, and daily
          essentials directly to your home. Our mission is to simplify grocery
          shopping while maintaining the highest quality standards.
        </p>

        <ul class="list-unstyled mt-4">
          <li class="mb-2">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            100% Quality Verified Products
          </li>
          <li class="mb-2">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Same Day / Next Day Delivery
          </li>
          <li class="mb-2">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Secure Digital Payments
          </li>
          <li class="mb-2">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Customer Friendly Return Policy
          </li>
        </ul>

        <a href="about.php" class="btn btn-success px-4 py-2 mt-3">
          Learn More
        </a>
      </div>

      <!-- IMAGE -->
      <div class="col-md-6 text-center">
        <img src="images/goc.jpg" alt="Online Grocery"
             class="img-fluid shadow about-img">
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

</div>
</footer>
</body>
</html>
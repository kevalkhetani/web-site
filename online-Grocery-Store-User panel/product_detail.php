<?php
session_start();

/* ===============================
   DATABASE CONNECTION
=============================== */
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed");
}

/* ===============================
   GET PRODUCT ID
=============================== */
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
if($product_id <= 0){
    die("Invalid Product");
}

/* ===============================
   FETCH PRODUCT DATA
=============================== */
$q = mysqli_query($conn,"
    SELECT 
        p.product_id,
        p.product_name,
        p.product_unit,
        p.product_price,
        p.product_discount,
        p.product_image,
        p.product_description,
        c.category_name
    FROM product_detail p
    LEFT JOIN category_detail c ON p.category_id = c.category_id
    WHERE p.product_id = $product_id
    AND p.product_status = 1
");

$product = mysqli_fetch_assoc($q);
if(!$product){
    die("Product Not Found");
}

/* ===============================
   PRICE CALCULATION
=============================== */
$price = (float)$product['product_price'];
$discount = (int)$product['product_discount'];
$final_price = $price;

if($discount > 0){
    $final_price = $price - ($price * $discount / 100);
}

/* ===============================
   CART COUNT
=============================== */
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['product_name']) ?> | Online Grocery</title>
<link rel="icon" type="image/png" href="images/favicon.png">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4fdf8;
    font-family:'Segoe UI',sans-serif;
}

/* ===== NAVBAR ===== */
.navbar{ background:#198754; }
.nav-link{ color:#fff!important; font-weight:600; }
.nav-link:hover{ color:#d1fae5!important; }
.navbar-brand img{ height:48px; }

.cart-icon{ position:relative; color:#fff; font-size:22px; }
.cart-count{
    position:absolute; top:-6px; right:-10px;
    background:red; color:#fff;
    font-size:12px; padding:2px 6px;
    border-radius:50%;
}

/* ===== PRODUCT SECTION ===== */
.product-wrapper{
    background:#fff;
    border-radius:20px;
    padding:40px;
    box-shadow:0 25px 60px rgba(0,0,0,0.1);
}

.product-img-box{
    background:#f0fff6;
    border-radius:18px;
    padding:25px;
    text-align:center;
}

.product-img-box img{
    max-height:300px;
    transition:transform .4s ease;
}

.product-img-box:hover img{
    transform:scale(1.1);
}

/* PRICE BOX */
.price-box{
    background:#ecfdf5;
    border:1px dashed #34d399;
    padding:18px;
    border-radius:15px;
}

.discount-badge{
    background:#dc2626;
    color:white;
    padding:5px 10px;
    border-radius:12px;
    font-size:13px;
}

/* QUANTITY */
.qty-box input{
    width:60px;
    text-align:center;
}

/* DELIVERY INFO */
.info-box{
    background:#f8fafc;
    border-radius:12px;
    padding:12px 15px;
    font-size:14px;
}


</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
<div class="container">

<a class="navbar-brand" href="index2.php">
    <a href="index2.php" class="navbar-brand"><img src="Untitled.jpg"></a>
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav mx-auto gap-3">
<li class="nav-item"><a class="nav-link" href="index2.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="category.php">Shop</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contactus.php">Contact</a></li>
</ul>

<div class="d-flex align-items-center gap-3">

<?php if(isset($_SESSION['user'])): ?>
<span class="nav-link"><i class="bi bi-person"></i> <?= $_SESSION['user'] ?></span>
<?php else: ?>
<a class="nav-link" href="login.php"><i class="bi bi-person"></i> Login</a>
<?php endif; ?>

<a href="cart.php" class="cart-icon">
    <i class="bi bi-cart-fill"></i>
</a>
</div>

</div>
</div>
</nav>

<!-- ===== PRODUCT DETAILS ===== -->
<div class="container my-5">

<a href="category.php" class="btn btn-outline-success mb-4">
<i class="bi bi-arrow-left"></i> Continue Shopping
</a>

<div class="product-wrapper">
<div class="row g-5 align-items-center">

<!-- IMAGE -->
<div class="col-md-5">
<div class="product-img-box">
<img src="images/<?= htmlspecialchars($product['product_image'] ?: 'placeholder.png') ?>" class="img-fluid">
</div>
</div>

<!-- DETAILS -->
<div class="col-md-7">

<h2 class="fw-bold text-success"><?= htmlspecialchars($product['product_name']) ?></h2>

<p class="text-muted">
Category: <b class="text-success"><?= htmlspecialchars($product['category_name']) ?></b>
</p>

<!-- PRICE -->
<div class="price-box mb-3">

<?php if($discount>0): ?>
<span class="discount-badge mb-2 d-inline-block"><?= $discount ?>% OFF</span>
<?php endif; ?>

<h3 class="text-success mb-0">
₹<?= number_format($final_price,2) ?>
<?php if($discount>0): ?>
<del class="text-muted fs-6">₹<?= number_format($price,2) ?></del>
<?php endif; ?>
</h3>

<small class="text-muted">per <?= htmlspecialchars($product['product_unit']) ?></small>
</div>




<!-- DESCRIPTION -->
<h6 class="fw-bold text-success">Product Description</h6>
<p><?= nl2br(htmlspecialchars($product['product_description'])) ?></p>

<!-- ACTIONS -->
<form method="post" action="cart.php" class="mt-4">

<input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

<div class="d-flex align-items-center gap-3 mb-3 qty-box">
<label class="fw-semibold">Qty:</label>
<input type="number" name="qty" value="1" min="1" class="form-control">
</div>

<div class="d-flex gap-3 flex-wrap">
<?php if(isset($_SESSION['user'])): ?>
    <button type="submit" class="btn btn-success btn-lg px-4">
    <i class="bi bi-cart-plus"></i> Add to Cart
    </button>

    <button type="submit" name="buy_now" value="1" class="btn btn-outline-success btn-lg px-4">
    <i class="bi bi-lightning-fill"></i> Buy Now
    </button>
<?php else: ?>
    <a href="login.php" class="btn btn-success btn-lg px-4">
    <i class="bi bi-cart-plus"></i> Add to Cart
    </a>

    <a href="login.php" class="btn btn-outline-success btn-lg px-4">
    <i class="bi bi-lightning-fill"></i> Buy Now
    </a>
<?php endif; ?>
</div>

</form>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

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
   CART CHECK
================================ */
if(empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

/* ===============================
   CALCULATE TOTAL
================================ */
$grand_total = 0;
$cart_items = [];

foreach($_SESSION['cart'] as $pid => $qty){
    $res = mysqli_query($conn,"SELECT * FROM product_detail WHERE product_id=$pid");
    if($res && $row = mysqli_fetch_assoc($res)){
        $row['qty'] = $qty;
        $row['total'] = $row['product_price'] * $qty;
        $grand_total += $row['total'];
        $cart_items[] = $row;
    }
}

$cart_count = array_sum($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Online Grocery Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(180deg,#f1f7f4,#f9fbfa);
    font-family: "Segoe UI", system-ui, sans-serif;
}

/* NAVBAR */
.navbar{background:linear-gradient(90deg,#198754,#16a34a);padding:14px 0;}
.navbar-brand img{height:50px;}
.nav-link{color:#fff!important;font-weight:600;}
.cart-icon{position:relative;color:white;font-size:22px;}
.cart-count{position:absolute;top:-6px;right:-10px;background:#dc3545;color:white;font-size:12px;padding:2px 6px;border-radius:50%;}



/* MAIN TITLE */
.page-title{
    font-weight:800;letter-spacing:.3px;
}

/* CARD */
.checkout-card{
    background:#fff;border-radius:18px;padding:22px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    border:1px solid #eef3f0;
}

/* CARD HEADER */
.card-head{
    display:flex;align-items:center;
    padding-bottom:12px;margin-bottom:15px;
    border-bottom:1px dashed #dfe9e4;
}
.step-badge{
    width:34px;height:34px;border-radius:50%;
    background:linear-gradient(135deg,#22c55e,#15803d);
    color:white;display:flex;align-items:center;justify-content:center;
    font-weight:700;margin-right:12px;
}
.checkout-title{font-weight:800;color:#14532d;margin:0}

/* FORM */
.section-label{font-weight:600;margin-bottom:6px;font-size:14px}
.form-control{
    border-radius:12px;padding:10px 12px;border:1px solid #dfe9e4;
}
.form-control:focus{
    border-color:#198754;
    box-shadow:0 0 0 .15rem rgba(25,135,84,.25);
}

/* PAYMENT */
.form-check-input:checked{background-color:#198754;border-color:#198754}

/* SUMMARY */
.summary-row{display:flex;justify-content:space-between;font-size:14px}
.summary-total{
    font-size:20px;font-weight:800;color:#15803d;
}

/* PAY BUTTON */
.place-btn{
    border-radius:14px;font-weight:700;
    letter-spacing:.3px;padding:12px;
}

/* STICKY */
@media(min-width:992px){
    .sticky-summary{position:sticky;top:95px;}
}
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

<!-- CHECKOUT -->
<div class="container my-5">

<h3 class="page-title mb-4">Secure Checkout</h3>

<div class="row g-4">

<!-- LEFT -->
<div class="col-lg-7">

<!-- ADDRESS -->
<div class="checkout-card mb-4">
<div class="card-head">
<div class="step-badge">1</div>
<h5 class="checkout-title">Delivery Address</h5>
</div>

<form method="post" action="place_order.php">

<div class="row">
<div class="col-md-6 mb-3">
<label class="section-label">Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="section-label">Mobile Number</label>
<input type="text" name="phone" class="form-control" required>
</div>
</div>

<div class="mb-3">
<label class="section-label">Delivery Address</label>
<textarea name="address" class="form-control" rows="3" required></textarea>
</div>

</div>

<!-- PAYMENT -->
<div class="checkout-card mb-4">
<div class="card-head">
<div class="step-badge">2</div>
<h5 class="checkout-title">Payment Method</h5>
</div>

<div class="form-check mb-2">
<input class="form-check-input" type="radio" name="payment" checked>
<label class="form-check-label fw-semibold">
Cash on Delivery (COD)
</label>
</div>


</div>

<!-- CONFIRM -->
<div class="checkout-card">
<div class="card-head">
<div class="step-badge">3</div>
<h5 class="checkout-title">Confirm Order</h5>
</div>

<button type="submit" name="confirm_order" class="btn btn-success btn-lg w-100 place-btn">
Place Order <i class="bi bi-check-circle ms-1"></i>
</button>

<a href="cart.php" class="btn btn-outline-secondary w-100 mt-2 rounded-pill">
← Back to Cart
</a>

</form>
</div>

</div>

<!-- RIGHT SUMMARY -->
<div class="col-lg-5">
<div class="checkout-card sticky-summary">

<h5 class="checkout-title mb-3">Order Summary</h5>

<?php foreach($cart_items as $item): ?>
<div class="summary-row mb-3 align-items-center">
    <div class="d-flex align-items-center gap-2">
        <img src="images/<?= htmlspecialchars($item['product_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">

        <span><?= htmlspecialchars($item['product_name']) ?> × <?= $item['qty'] ?></span>
    </div> 
    <span>₹ <?= number_format($item['total'],2) ?></span>
</div>
<?php endforeach; ?>

<hr>

<div class="summary-row mb-2">
<span>Subtotal</span>
<span>₹ <?= number_format($grand_total,2) ?></span>
</div>

<div class="summary-row mb-2">
<span>Delivery</span>
<span class="text-success fw-semibold">FREE</span>
</div>

<hr>

<div class="summary-row summary-total">
<span>Total Payable</span>
<span>₹ <?= number_format($grand_total,2) ?></span>
</div>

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

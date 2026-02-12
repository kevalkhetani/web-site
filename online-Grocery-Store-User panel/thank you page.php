<?php
session_start();

/* ===============================
   DATABASE CONNECTION
================================ */
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

/* ===============================
   FETCH CATEGORIES FOR FOOTER
================================ */
$categories = [];
$result = mysqli_query($conn,"
    SELECT category_id, category_name 
    FROM category_detail 
    ORDER BY category_name ASC
");

if($result){
    while($row = mysqli_fetch_assoc($result)){
        $categories[] = $row;
    }
}

/* ===============================
   CLEAR CART AFTER ORDER
================================ */
if(isset($_SESSION['cart'])){
    unset($_SESSION['cart']);
}
$cart_count = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmed | Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --primary-green: #198754;
    --accent-green: #16a34a;
    --light-bg: #f8f9fa;
}

body {
    font-family: "Inter", sans-serif;
    background: #fdfdfd;
    margin: 0;
    overflow-x: hidden;
}

/* ================= HEADER (IDENTICAL TO INDEX2) ================= */
.main-header {
    background: linear-gradient(90deg,#198754,#16a34a);
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}
.navbar { padding: 14px 0; }
.navbar-brand img { height: 50px; }
.nav-link { color: #ffffff !important; font-weight: 600; transition: 0.3s; }
.nav-link:hover { color: #d1fae5 !important; }

/* ================= THANK YOU CONTENT ================= */
.thankyou-section {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    background: radial-gradient(circle at top right, rgba(25, 135, 84, 0.05), transparent),
                radial-gradient(circle at bottom left, rgba(22, 163, 74, 0.05), transparent);
}

.thankyou-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(25, 135, 84, 0.1);
    border-radius: 30px;
    padding: 60px 40px;
    max-width: 600px;
    width: 100%;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

.success-icon-wrapper {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #198754, #16a34a);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 30px;
    box-shadow: 0 10px 25px rgba(25, 135, 84, 0.3);
    animation: scaleIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

@keyframes scaleIn {
    from { transform: scale(0); }
    to { transform: scale(1); }
}

.success-icon-wrapper i {
    font-size: 50px;
    color: white;
}

.thankyou-card h1 {
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 15px;
    font-size: 2.2rem;
}

.thankyou-card p {
    color: #6c757d;
    font-size: 1.1rem;
    margin-bottom: 35px;
}

.action-btns {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-primary-grocery {
    background: linear-gradient(135deg, #198754, #16a34a);
    border: none;
    border-radius: 12px;
    padding: 14px 28px;
    font-weight: 700;
    color: white;
    transition: all 0.3s;
    text-decoration: none;
}

.btn-primary-grocery:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(25, 135, 84, 0.25);
    color: white;
}

.btn-outline-grocery {
    border: 2px solid #198754;
    color: #198754;
    background: transparent;
    border-radius: 12px;
    padding: 12px 26px;
    font-weight: 700;
    transition: all 0.3s;
    text-decoration: none;
}

.btn-outline-grocery:hover {
    background: #198754;
    color: white;
}

/* ================= FOOTER (IDENTICAL TO INDEX2) ================= */
.footer {
  background-color: #0f172a;
  color: #cbd5e1;
  font-size: 15px;
  padding-top: 60px;
}
.footer-logo { max-width: 180px; }
.footer-text { line-height: 1.7; color: #94a3b8; }
.footer-title { color: #ffffff; margin-bottom: 15px; font-size: 18px; position: relative; }
.footer-title::after { content: ""; width: 40px; height: 2px; background: #22c55e; position: absolute; bottom: -6px; left: 0; }
.footer-links { list-style: none; padding: 0; }
.footer-links li { margin-bottom: 10px; }
.footer-links a { text-decoration: none; color: #94a3b8; transition: all 0.3s ease; }
.footer-links a:hover { color: #22c55e; padding-left: 5px; }
.footer-social a { display: inline-block; margin-right: 12px; color: #cbd5e1; font-size: 18px; transition: 0.3s; }
.footer-divider { border-color: #1e293b; margin: 30px 0 15px; }
.footer-bottom { font-size: 14px; color: #94a3b8; text-align: center; padding-bottom: 20px;}
</style>
</head>

<body>

<!-- ================= HEADER ================= -->
<header class="main-header shadow-sm">
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
    <a href="index2.php" class="navbar-brand">
        <img src="Untitled.jpg" alt="Logo">
    </a>
    <div class="collapse navbar-collapse d-flex justify-content-center">
        <ul class="navbar-nav gap-lg-3">
            <li class="nav-item"><a class="nav-link" href="index2.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php">Shop</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="Contactus.php">Contact Us</a></li>
        </ul>
    </div>
    <div class="ms-auto">
        <a href="cart.php" class="text-white position-relative" style="font-size:22px;">
            <i class="bi bi-cart-fill"></i>
        </a>
    </div>
</div>
</nav>
</header>

<!-- ================= MAIN CONTENT ================= -->
<section class="thankyou-section">
    <div class="thankyou-card">
        <div class="success-icon-wrapper">
            <i class="bi bi-check-lg"></i>
        </div>
        <h1>Order Confirmed!</h1>
        <p>Thank you for your purchase. Your groceries will be hand-picked and delivered to your doorstep shortly.</p>
        <div class="action-btns">
            <a href="category.php" class="btn-primary-grocery">Continue Shopping</a>
            <a href="index2.php" class="btn-outline-grocery">Go to Home</a>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6">
        <img src="images/image.png" alt="Logo" class="footer-logo mb-3">
        <p class="footer-text">Fresh vegetables, fruits, and daily essentials delivered straight to your doorstep.</p>
      </div>
      <div class="col-lg-2 col-md-6">
        <h5 class="footer-title">Quick Links</h5>
        <ul class="footer-links">
          <li><a href="index2.php">Home</a></li>
          <li><a href="category.php">Shop</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="cart.php">Cart</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Contact Us</h5>
        <ul class="footer-links">
          <li>Ahmedabad, Gujarat<br>+91 98765 43210<br>support@onlinegrocery.com</li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Policy</h5>
        <ul class="footer-links">
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Return Policy</a></li>
        </ul>
      </div>
    </div>
    <hr class="footer-divider">
    <div class="footer-bottom">
      © <?php echo date('Y'); ?> <strong>Online Grocery Store</strong>. All Rights Reserved.
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

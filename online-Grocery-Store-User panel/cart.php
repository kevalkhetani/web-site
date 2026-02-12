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
   INIT CART
================================ */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===============================
   FUNCTION: SAVE CART TO DATABASE
================================ */
function saveCartToDatabase($conn, $user_id, $cart) {
    // First clear old cart items for this user
    mysqli_query($conn, "DELETE FROM user_cart WHERE user_id = $user_id");
    
    // Insert current cart items
    foreach($cart as $product_id => $quantity) {
        $product_id = intval($product_id);
        $quantity = intval($quantity);
        if($quantity > 0) {
            mysqli_query($conn, "INSERT INTO user_cart (user_id, product_id, quantity) 
                                 VALUES ($user_id, $product_id, $quantity)
                                 ON DUPLICATE KEY UPDATE quantity = $quantity");
        }
    }
}

/* ===============================
   ADD TO CART
================================ */
if(isset($_POST['product_id'])){
    $pid = intval($_POST['product_id']);
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;

    // ✅ SAVE TO DATABASE IF USER IS LOGGED IN
    if(isset($_SESSION['user_id'])) {
        saveCartToDatabase($conn, $_SESSION['user_id'], $_SESSION['cart']);
    }

    if(isset($_POST['buy_now'])){
        header("Location: checkout.php");
        exit;
    }

    $_SESSION['success_message'] = "Product added to cart successfully!";
    header("Location: ".$_SERVER['HTTP_REFERER']);
    exit;
}

/* ===============================
   UPDATE CART
================================ */
if(isset($_GET['action'], $_GET['id'])){
    $id = intval($_GET['id']);

    if($_GET['action']=="plus") $_SESSION['cart'][$id]++;
    if($_GET['action']=="minus" && $_SESSION['cart'][$id]>1) $_SESSION['cart'][$id]--;
    if($_GET['action']=="remove") unset($_SESSION['cart'][$id]);

    // ✅ SAVE TO DATABASE IF USER IS LOGGED IN
    if(isset($_SESSION['user_id'])) {
        saveCartToDatabase($conn, $_SESSION['user_id'], $_SESSION['cart']);
    }

    header("Location: cart.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Cart | Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-green: #198754;
    --primary-light: #e8f5e9;
    --text-dark: #1e293b;
    --text-muted: #64748b;
    --bg-light: #f8fafc;
}

body {
    background: var(--bg-light);
    font-family: 'Inter', -apple-system, sans-serif;
    color: var(--text-dark);
}

/* NAVBAR (Keeping structure from restored category.php) */
.navbar {
    background: linear-gradient(90deg, #198754, #16a34a);
    padding: 14px 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.navbar-brand img { height: 50px; }
.nav-link { color: #fff !important; font-weight: 600; transition: 0.3s; }
.nav-link:hover { opacity: 0.8; }
.cart-icon { position: relative; color: white; font-size: 22px; }
.cart-count { 
    position: absolute; 
    top: -6px; 
    right: -10px; 
    background: #dc3545; 
    color: white; 
    font-size: 11px; 
    padding: 2px 6px; 
    border-radius: 50%;
    font-weight: 700;
}

/* CART CONTAINER */
.cart-wrapper {
    padding: 40px 0 80px;
}

.cart-card {
    background: #fff;
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    overflow: hidden;
}

.cart-header {
    padding: 25px 30px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-header h4 {
    margin: 0;
    font-weight: 700;
    color: var(--text-dark);
}

/* CART ITEMS */
.cart-item {
    padding: 25px 30px;
    border-bottom: 1px solid #f1f5f9;
    transition: 0.3s;
    display: flex;
    align-items: center;
}

.cart-item:last-child {
    border-bottom: none;
}

.cart-item:hover {
    background-color: #fdfdfd;
}

.item-img-box {
    width: 100px;
    height: 100px;
    background: #f8fafc;
    border-radius: 15px;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.item-img-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.item-info {
    flex-grow: 1;
    padding-left: 20px;
}

.item-name {
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 4px;
    color: var(--text-dark);
    text-decoration: none;
    display: block;
}

.item-unit {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin-bottom: 10px;
}

.item-price {
    font-weight: 700;
    color: var(--primary-green);
    font-size: 1.1rem;
}

/* QUANTITY CONTROLS */
.qty-controls {
    display: flex;
    align-items: center;
    background: #f1f5f9;
    border-radius: 12px;
    padding: 5px;
    margin: 0 40px;
}

.qty-btn {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 8px;
    color: var(--primary-green);
    text-decoration: none;
    font-weight: 700;
    transition: 0.2s;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.qty-btn:hover {
    background: var(--primary-green);
    color: #fff;
}

.qty-value {
    padding: 0 15px;
    font-weight: 600;
    min-width: 40px;
    text-align: center;
}

.item-total {
    min-width: 120px;
    text-align: right;
    font-weight: 800;
    font-size: 1.2rem;
    color: var(--text-dark);
}

.remove-btn {
    margin-left: 30px;
    color: #cbd5e1;
    font-size: 1.2rem;
    transition: 0.3s;
    cursor: pointer;
}

.remove-btn:hover {
    color: #ef4444;
    transform: scale(1.1);
}

/* SUMMARY CARD */
.summary-card {
    background: #fff;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    position: sticky;
    top: 100px;
}

.summary-title {
    font-weight: 700;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f1f5f9;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    color: var(--text-muted);
}

.summary-row.total {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px dashed #e2e8f0;
    color: var(--text-dark);
    font-weight: 800;
    font-size: 1.3rem;
}

.btn-checkout {
    background: linear-gradient(135deg, #198754, #16a34a);
    border: none;
    border-radius: 12px;
    padding: 16px;
    color: #fff;
    font-weight: 700;
    width: 100%;
    margin-top: 25px;
    transition: 0.3s;
    box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
}

.btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(25, 135, 84, 0.4);
    color: #fff;
}

.btn-continue {
    display: block;
    text-align: center;
    color: var(--text-muted);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 20px;
}

.btn-continue:hover {
    color: var(--primary-green);
}

/* EMPTY CART */
.empty-cart-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart-icon {
    font-size: 5rem;
    color: #e2e8f0;
    margin-bottom: 20px;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .cart-item {
        flex-wrap: wrap;
    }
    .qty-controls {
        margin: 20px 0 0 0;
        order: 3;
        width: 100%;
        justify-content: center;
    }
    .item-total {
        margin-top: 20px;
        order: 4;
        width: 50%;
        text-align: left;
        padding-left: 10px;
    }
    .remove-btn {
        margin-top: 20px;
        order: 5;
        width: 50%;
        text-align: right;
    }
}
</style>
</head>

<body>

<!-- HEADER (Restored structure) -->
<nav class="navbar navbar-expand-lg navbar-dark shadow sticky-top">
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
<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
<i class="bi bi-person-circle"></i> <?= $_SESSION['user'] ?>
</a>
<ul class="dropdown-menu dropdown-menu-end shadow border-0">
<li><a class="dropdown-item" href="login.php?logout=1"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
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



<!-- CART CONTENT -->
<div class="container cart-wrapper">
    
    <div class="row g-4">
        
        <!-- LEFT SIDE: CART ITEMS -->
        <div class="col-lg-8">
            <div class="cart-card">
                <div class="cart-header">
                    <h4>Shopping Cart</h4>
                    <span class="text-muted fw-medium"><?= array_sum($_SESSION['cart']) ?> Items</span>
                </div>

                <div class="cart-body">
                    <?php if(empty($_SESSION['cart'])): ?>
                        <div class="empty-cart-state">
                            <i class="bi bi-cart-x empty-cart-icon"></i>
                            <h4 class="fw-bold">Your cart is empty</h4>
                            <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                            <a href="category.php" class="btn btn-success rounded-pill px-4 mt-3">Start Shopping</a>
                        </div>
                    <?php else: 
                        $grand_total = 0;
                        foreach($_SESSION['cart'] as $pid => $qty):
                            $res = mysqli_query($conn, "SELECT * FROM product_detail WHERE product_id = $pid");
                            if(!$p = mysqli_fetch_assoc($res)) continue;

                            $total = $p['product_price'] * $qty;
                            $grand_total += $total;
                    ?>
                        <div class="cart-item">
                            <div class="item-img-box">
                                <img src="images/<?= htmlspecialchars($p['product_image']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>">
                            </div>
                            
                            <div class="item-info">
                                <a href="product_detail.php?product_id=<?= $pid ?>" class="item-name"><?= htmlspecialchars($p['product_name']) ?></a>
                                <div class="item-unit"><?= $p['product_unit'] ?></div>
                                <div class="item-price">₹ <?= number_format($p['product_price'], 2) ?></div>
                            </div>

                            <div class="qty-controls">
                                <a href="cart.php?action=minus&id=<?= $pid ?>" class="qty-btn">−</a>
                                <span class="qty-value"><?= $qty ?></span>
                                <a href="cart.php?action=plus&id=<?= $pid ?>" class="qty-btn">+</a>
                            </div>

                            <div class="item-total">
                                ₹ <?= number_format($total, 2) ?>
                            </div>

                            <a href="cart.php?action=remove&id=<?= $pid ?>" class="remove-btn" title="Remove Item">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                
                <?php if(!empty($_SESSION['cart'])): ?>
                <div class="p-3 bg-light text-center">
                    <a href="category.php" class="text-success text-decoration-none fw-bold small">
                        <i class="bi bi-plus-lg me-1"></i> Add More Products
                    </a>
                </div>
                <?php endif; ?>
            </div>




<a href="category.php"
   style="
     display:block;
     width:30%;
     background:linear-gradient(180deg,#1fb35a,#148f45);
      color:white;
     padding:12px;
     border-radius:12px;
     text-align:center;
     font-size:16px;
     font-weight:600;
     text-decoration:none;
     box-shadow:0 4px 8px rgba(0,0,0,0.12);
   ">
   Continue Shopping
</a>



        </div>

        <!-- RIGHT SIDE: SUMMARY -->
        <?php if(!empty($_SESSION['cart'])): ?>
        <div class="col-lg-4">
            <div class="summary-card">
                <h5 class="summary-title">Order Summary</h5>
                
                <div class="summary-row">
                    <span>Items Subtotal</span>
                    <span>₹ <?= number_format($grand_total, 2) ?></span>
                </div>
                
                <div class="summary-row">
                    <span>Delivery Charges</span>
                    <span class="text-success fw-bold">FREE</span>
                </div>

                <div class="summary-row total">
                    <span>Grand Total</span>
                    <span>₹ <?= number_format($grand_total, 2) ?></span>
                </div>

                <a href="checkout.php" class="btn btn-checkout">
                    Proceed to Checkout
                </a>
            </div>
            
            <div class="mt-4 p-3 bg-white rounded-4 shadow-sm border text-center small">
                <i class="bi bi-shield-check text-success me-2"></i>
                <span class="text-muted">Secure Checkout & Fast Delivery</span>
            </div>
        </div>
        <?php endif; ?>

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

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
   CART INIT
================================ */
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

/* ===============================
   FETCH CATEGORIES
================================ */
$categories = [];
$res = mysqli_query($conn,"SELECT category_id, category_name FROM category_detail");
while($row=mysqli_fetch_assoc($res)){
    $categories[] = $row;
}

/* ===============================
   SELECT CATEGORY
================================ */
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

/* ===============================
   SEARCH
================================ */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

/* ===============================
   FETCH PRODUCTS
================================ */
if($category_id > 0 && $search != ''){
    $sql = "SELECT * FROM product_detail 
            WHERE product_status=1 
            AND category_id=$category_id 
            AND product_name LIKE '%$search%'";
}
elseif($category_id > 0){
    $sql = "SELECT * FROM product_detail 
            WHERE product_status=1 
            AND category_id=$category_id";
}
elseif($search != ''){
    $sql = "SELECT * FROM product_detail 
            WHERE product_status=1 
            AND product_name LIKE '%$search%'";
}
else{
    $sql = "SELECT * FROM product_detail WHERE product_status=1";
}
$products = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products | Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(to bottom,#f0fdf4,#ecfeff);
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar{background:linear-gradient(90deg,#198754,#16a34a);padding:14px 0;}
.navbar-brand img{height:50px;}
.nav-link{color:#fff!important;font-weight:600;}
.cart-icon{position:relative;color:white;font-size:22px;}
.cart-count{position:absolute;top:-6px;right:-10px;background:#dc3545;color:white;font-size:12px;padding:2px 6px;border-radius:50%;}

/* CATEGORY BUTTONS */
.category-btns .btn{border-radius:30px;padding:6px 18px;font-weight:500;}

/* MINI SEARCH */
.search-mini input{
    width:180px;
    border-radius:20px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

/* PRODUCT CARD */
.card{border:none;border-radius:18px;overflow:hidden;transition:.3s;box-shadow:0 10px 25px rgba(0,0,0,0.08);}
.card:hover{transform:translateY(-6px);box-shadow:0 18px 35px rgba(0,0,0,0.12);}
.card-img-top{height:180px;object-fit:cover;transition:.3s;}
.card:hover .card-img-top{transform:scale(1.05);}
.card-body h6{font-weight:600;min-height:40px;}

/* SUCCESS TOAST */
#cartMsg{
    position:fixed;
    top:90px;
    right:25px;
    z-index:9999;
    animation:slideIn .4s ease;
}
@keyframes slideIn{
    from{opacity:0;transform:translateX(30px);}
    to{opacity:1;transform:translateX(0);}
}
.fade-out{opacity:0;transition:.5s;}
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

<!-- SUCCESS MESSAGE -->
<?php if(isset($_SESSION['success_message'])): ?>
<div id="cartMsg" class="alert alert-success py-2 px-3 small d-inline-flex align-items-center gap-2 shadow">
<i class="bi bi-check-circle-fill"></i>
<?= $_SESSION['success_message']; ?>
</div>
<?php unset($_SESSION['success_message']); endif; ?>

<!-- CATEGORY -->
<div class="container text-center my-4 category-btns">
<a href="category.php?category_id=0" class="btn <?= $category_id==0?'btn-success':'btn-outline-success' ?> m-1">All</a>

<?php foreach($categories as $c): ?>
<a href="category.php?category_id=<?= $c['category_id'] ?>" class="btn <?= $category_id==$c['category_id']?'btn-success':'btn-outline-success' ?> m-1">
<?= ucfirst($c['category_name']) ?>
</a>
<?php endforeach; ?>
</div>

<!-- SMALL SEARCH (ONLY WHEN CATEGORY SELECTED) -->
<?php if($category_id > 0): ?>
<div class="container mb-3">
<div class="d-flex justify-content-end">
<form method="get" class="search-mini d-flex align-items-center">
<input type="hidden" name="category_id" value="<?= $category_id ?>">
<input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
class="form-control form-control-sm me-2" placeholder="Search...">
<button class="btn btn-success btn-sm rounded-pill">
<i class="bi bi-search"></i>
</button>
</form>
</div>
</div>
<?php endif; ?>

<!-- PRODUCTS -->
<div class="container mb-5">
<div class="row g-4">

<?php if(mysqli_num_rows($products)>0): while($p=mysqli_fetch_assoc($products)): ?>

<div class="col-lg-3 col-md-4 col-sm-6">
<div class="card h-100 text-center">

<a href="product_detail.php?product_id=<?= $p['product_id'] ?>">
<img src="images/<?= $p['product_image'] ?: 'placeholder.png' ?>" class="card-img-top">
</a>

<div class="card-body">
<h6>
<a href="product_detail.php?product_id=<?= $p['product_id'] ?>" class="text-dark text-decoration-none">
<?= htmlspecialchars($p['product_name']) ?>
</a>
</h6>

<p class="fw-bold text-success mb-2">
₹<?= number_format($p['product_price'],2) ?> / <?= $p['product_unit'] ?>
</p>

<?php if(isset($_SESSION['user_id'])): ?>
<form method="post" action="cart.php">
<input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
<button class="btn btn-success btn-sm w-100">Add to Cart</button>
</form>
<?php else: ?>
<a href="login.php" class="btn btn-outline-success btn-sm w-100">Add to Cart</a>
<?php endif; ?>
</div>
</div>
</div>

<?php endwhile; else: ?>
<h4 class="text-center text-danger">No Products Found</h4>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const msg = document.getElementById("cartMsg");
if(msg){
    setTimeout(()=>msg.classList.add("fade-out"),2500);
    setTimeout(()=>msg.remove(),3000);
}
</script>

</body>
</html>

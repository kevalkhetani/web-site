<?php
session_start();

/* ===============================
// DATABASE CONNECTION
================================ */
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

/* ===============================
// CHECK LOGIN
================================ */
if(!isset($_SESSION['user_name'])){
    header("Location: login.php");
    exit();
}

/* ===============================
// FETCH CATEGORIES
================================ */
$categories = [];
$result = mysqli_query($conn,
    "SELECT category_name 
     FROM category_detail 
     WHERE category_status=1 
     ORDER BY category_name ASC"
);
while($row = mysqli_fetch_assoc($result)){
    $categories[] = $row['category_name'];
}

/* ===============================
// FETCH USER ORDERS
================================ */
$user_name = mysqli_real_escape_string($conn, $_SESSION['user_name']);
$orders = [];

$order_query = mysqli_query($conn,
    "SELECT order_id, user_name, total_amount, order_dateTime, product_name, product_quantity, product_price 
     FROM order_detail 
     WHERE user_name='$user_name' 
     ORDER BY order_dateTime DESC"
);

while($order = mysqli_fetch_assoc($order_query)){
    $orders[] = $order;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | Online Grocery Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f0f7f2;
    font-family:Arial, sans-serif;
}
.nav-menu a{
    color:black;
    text-decoration:none;
    font-weight:bold;
}
.nav-menu a:hover{
    color:#1e7e34;
}
.table-container{
    max-width:1100px;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
h2{
    color:#1e7e34;
    font-weight:700;
    margin-bottom:20px;
}
</style>
</head>

<body>

<!-- ================= HEADER ================= -->
<header class="bg-success py-2">
<div class="container">
<div class="d-flex align-items-center justify-content-between">

<a href="index2.php">
    <img src="image.png" height="50" alt="Logo">
</a>

<nav class="nav-menu d-flex gap-4 align-items-center">
<a href="index2.php">Home</a>

<div class="dropdown">
<a class="btn dropdown-toggle fw-bold" data-bs-toggle="dropdown" href="#">Shop</a>
<ul class="dropdown-menu">
<?php foreach($categories as $cat): ?>
<li>
<a class="dropdown-item" href="category.php?category=<?= urlencode($cat); ?>">
    <?= ucfirst($cat); ?>
</a>
</li>
<?php endforeach; ?>
</ul>
</div>

<a href="about.php">About Us</a>
</nav>

<a href="cart.php" class="fw-bold text-black text-decoration-none">
🛒 (<?= count($_SESSION['cart'] ?? []); ?>)
</a>

</div>
</div>
</header>

<!-- ================= ORDERS ================= -->
<div class="table-container">
<h2>My Orders</h2>

<?php if(count($orders) > 0): ?>
<table class="table table-bordered table-striped">
<thead class="table-success">
<tr>
    <th>Order ID</th>
    <th>User Name</th>
    <th>Product Name</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Total Amount</th>
    <th>Order Date & Time</th>
</tr>
</thead>
<tbody>

<?php foreach($orders as $order): ?>
<tr>
    <td>#<?= $order['order_id']; ?></td>
    <td><?= htmlspecialchars($order['user_name']); ?></td>
    <td><?= htmlspecialchars($order['product_name']); ?></td>
    <td><?= $order['product_quantity']; ?></td>
    <td>₹<?= number_format($order['product_price'],2); ?></td>
    <td>₹<?= number_format($order['total_amount'], 2); ?></td>
    <td><?= date('d M Y, h:i A', strtotime($order['order_dateTime'])); ?></td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

<?php else: ?>
<p class="text-center">You have not placed any orders yet.</p>
<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

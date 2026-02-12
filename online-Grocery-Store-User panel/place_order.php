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
   USER NAME
================================ */
if(isset($_SESSION['user'])){
    $customer_name = mysqli_real_escape_string($conn, $_SESSION['user']);
}else{
    $customer_name = mysqli_real_escape_string($conn, $_POST['name'] ?? 'Guest');
}

/* ===============================
   CONFIRM ORDER
================================ */
if(isset($_POST['confirm_order'])){

    $order_date = date("Y-m-d H:i:s");

    // 🔹 Get phone & address from checkout form
    $mobile_number = mysqli_real_escape_string($conn, $_POST['phone']);
    $customer_address = mysqli_real_escape_string($conn, $_POST['address']);

    foreach($_SESSION['cart'] as $pid => $qty){

        $res = mysqli_query($conn,"SELECT * FROM product_detail WHERE product_id='$pid'");
        if(!$row = mysqli_fetch_assoc($res)) continue;

        $product_name  = mysqli_real_escape_string($conn, $row['product_name']);
        $product_price = $row['product_price'];
        $total_amount  = $product_price * $qty;

        mysqli_query($conn,"
            INSERT INTO order_detail
            (user_name, mobile_number, customer_address, product_name, product_quantity, product_price, total_amount, order_date)
            VALUES
            ('$customer_name','$mobile_number','$customer_address','$product_name','$qty','$product_price','$total_amount','$order_date')
        ");
    }

    // 🧹 Clear cart
    unset($_SESSION['cart']);

    // ✅ Redirect to Thank You page
    header("Location: thank you page.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Place Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{ background:#f3faf5; }
.table th{ background:#28a745; color:#fff; }
</style>
</head>

<body>

<div class="container py-5">

<h2 class="text-success fw-bold mb-4">🧾 Place Order</h2>

<p><strong>Customer:</strong> <?= htmlspecialchars($customer_name); ?></p>

<div class="card shadow">
<div class="card-body">

<table class="table table-bordered">
<thead>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>
</thead>

<tbody>
<?php
$grand_total = 0;
foreach($_SESSION['cart'] as $pid => $qty){
    $res = mysqli_query($conn,"SELECT * FROM product_detail WHERE product_id=$pid");
    if(!$row = mysqli_fetch_assoc($res)) continue;

    $total = $row['product_price'] * $qty;
    $grand_total += $total;
?>
<tr>
<td><?= htmlspecialchars($row['product_name']); ?></td>
<td><?= $qty; ?></td>
<td>₹ <?= number_format($row['product_price'],2); ?></td>
<td>₹ <?= number_format($total,2); ?></td>
</tr>
<?php } ?>
</tbody>
</table>

<h5 class="text-end text-success">
Grand Total: ₹ <?= number_format($grand_total,2); ?>
</h5>

<form method="post" class="text-end mt-4">
<button name="confirm_order" class="btn btn-success btn-lg">
Confirm Order ✅
</button>

<a href="cart.php" class="btn btn-outline-secondary btn-lg ms-2">
Back to Cart
</a>
</form>

</div>
</div>
</div>

</body>
</html>

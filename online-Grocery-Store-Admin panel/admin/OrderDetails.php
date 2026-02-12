<?php 
include "auth_check.php";

$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if(!isset($_GET['name']) || !isset($_GET['date'])){
    header("Location: OrderManagement.php");
    exit();
}

$customer_name = $conn->real_escape_string($_GET['name']);
$order_date = $conn->real_escape_string($_GET['date']);

// Fetch Order Summary
$sql_summary = "
SELECT 
    IFNULL(po.full_name, od.user_name) AS customer_name,
    IFNULL(po.mobile_number, od.mobile_number) AS mobile_number,
    IFNULL(po.delivery_address, od.customer_address) AS customer_address,
    od.order_date
FROM order_detail od
LEFT JOIN place_order po ON od.user_name = po.full_name AND od.order_date = po.order_date
WHERE od.user_name = '$customer_name' AND od.order_date = '$order_date'
LIMIT 1
";
$res_summary = $conn->query($sql_summary);
$order_info = $res_summary->fetch_assoc();

if(!$order_info){
    header("Location: OrderManagement.php");
    exit();
}

// Fetch Order Items
$sql_items = "
SELECT * FROM order_detail 
WHERE user_name = '$customer_name' AND order_date = '$order_date'
";
$result_items = $conn->query($sql_items);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Details | Online Grocery Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/fonts.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background:#f1f5f9; font-family:'Public Sans',sans-serif; margin:0; }
.sidebar { position:fixed; top:0; left:0; width:260px; height:100%; background:linear-gradient(180deg,#020617,#0f172a); color:#cbd5e1; padding-top:20px; }
.sidebar .logo-header { text-align:center; margin-bottom:20px; border-bottom:1px solid rgba(255,255,255,.08); padding-bottom:20px; }
.sidebar .logo-header img { height:40px; }
.nav-secondary { list-style:none; padding-left:0; }
.nav-secondary a { display:flex; align-items:center; padding:12px 20px; margin:6px 12px; border-radius:12px; text-decoration:none; color:#cbd5e1; font-weight:500; transition:0.3s; }
.nav-secondary a i { margin-right:12px; width:20px; text-align:center; }
.nav-secondary a:hover { background:rgba(255,255,255,.08); color:#fff !important; }
.nav-secondary .active { background:linear-gradient(135deg,#22c55e,#16a34a); color:#fff !important; font-weight:600; }

.main-panel { margin-left:260px; padding:35px; }
.page-card { background:#fff; border-radius:18px; padding:28px; box-shadow:0 15px 40px rgba(0,0,0,.08); }
.page-title { font-weight:800; font-size:24px; color:#1a202c; }

.info-section { background:#f8fafc; border-radius:12px; padding:20px; margin-bottom:25px; border:1px solid #e2e8f0; }
.info-label { font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:4px; }
.info-value { font-size:15px; font-weight:600; color:#1e293b; }

.table thead th { background:#f8fafc; color:#64748b; font-weight:600; text-transform:uppercase; font-size:12px; border:none; padding:15px; }
.table tbody td { padding:15px; color:#1e293b; font-size:14px; vertical-align:middle; }
.price-text { font-weight:700; color:#059669; }
.grand-total-box { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:15px 20px; text-align:right; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo-header">
        <img src="assets/img/Untitled.jpg" alt="Logo">
    </div>
    <ul class="nav-secondary">
        <li><a href="index.php"><i class="fas fa-chart-line"></i>Dashboard</a></li>
        <li><a href="admin list.php"><i class="fas fa-user-shield"></i>Admins</a></li>
        <li><a href="Usermanagement.php"><i class="fas fa-users"></i>Users</a></li>
        <li><a href="productmanagement.php"><i class="fas fa-box"></i>Products</a></li>
        <li><a href="Categorymanagement.php"><i class="fas fa-th-large"></i>Categories</a></li>
        <li><a href="OrderManagement.php" class="active"><i class="fas fa-shopping-cart"></i>Orders</a></li>
        <li><a href="contactus.php"><i class="fas fa-address-book"></i>Contact Us</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
    </ul>
</div>

<div class="main-panel">
    <div class="page-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="page-title m-0"><i class="fas fa-receipt text-success me-2"></i>Order Details</h3>
            <a href="OrderManagement.php" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-1"></i> Back to Orders
            </a>
        </div>

        <div class="row info-section">
            <div class="col-md-3">
                <div class="info-label">Customer Name</div>
                <div class="info-value"><?= htmlspecialchars($order_info['customer_name']); ?></div>
            </div>
            <div class="col-md-3">
                <div class="info-label">Mobile Number</div>
                <div class="info-value"><?= !empty($order_info['mobile_number']) ? htmlspecialchars($order_info['mobile_number']) : 'N/A'; ?></div>
            </div>
            <div class="col-md-3">
                <div class="info-label">Order Date</div>
                <div class="info-value"><?= date("d M Y, H:i", strtotime($order_info['order_date'])); ?></div>
            </div>
            <div class="col-md-3">
                <div class="info-label">Delivery Address</div>
                <div class="info-value"><?= !empty($order_info['customer_address']) ? htmlspecialchars($order_info['customer_address']) : 'N/A'; ?></div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $grand_total = 0;
                    while($item = $result_items->fetch_assoc()){ 
                        $grand_total += $item['total_amount'];
                    ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><strong><?= htmlspecialchars($item['product_name']); ?></strong></td>
                        <td class="text-center"><?= $item['product_quantity']; ?></td>
                        <td class="text-end">₹<?= number_format($item['product_price'], 2); ?></td>
                        <td class="text-end price-text">₹<?= number_format($item['total_amount'], 2); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="grand-total-box mt-3">
            <span class="text-muted fw-bold me-3">GRAND TOTAL</span>
            <span class="fs-4 fw-800 text-success">₹<?= number_format($grand_total, 2); ?></span>
        </div>
    </div>
</div>

<script src="assets/js/core/bootstrap.bundle.min.js"></script>
</body>
</html>

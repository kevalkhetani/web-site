<?php 
include "auth_check.php";

// ================= DATABASE CONNECTION =================
$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// ================= DELETE LOGIC =================
if(isset($_GET['delete_order'])){
    $name = $conn->real_escape_string($_GET['name']);
    $date = $conn->real_escape_string($_GET['date']);
    
    // Delete all items and header matching this order
    if($conn->query("DELETE FROM order_detail WHERE user_name = '$name' AND order_date = '$date'")){
        $conn->query("DELETE FROM place_order WHERE full_name = '$name' AND order_date = '$date'");
        echo "<script>alert('Order group deleted successfully!'); window.location.href='OrderManagement.php';</script>";
    } else {
        echo "<script>alert('Error deleting order group.'); window.location.href='OrderManagement.php';</script>";
    }
    exit();
}

// ================= FETCH GROUPED ORDERS =================
$sql = "
SELECT 
    MIN(od.order_id) as group_id,
    IFNULL(po.full_name, od.user_name) AS customer_name,
    IFNULL(po.mobile_number, od.mobile_number) AS mobile_number,
    IFNULL(po.delivery_address, od.customer_address) AS customer_address,
    SUM(od.total_amount) as grand_total,
    COUNT(od.order_id) as item_count,
    od.order_date
FROM order_detail od
LEFT JOIN place_order po ON od.user_name = po.full_name AND od.order_date = po.order_date
GROUP BY od.user_name, od.order_date
ORDER BY od.order_date DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/fonts.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== BODY ===== */
body {
    background:#f1f5f9;
    font-family:'Public Sans',sans-serif;
    margin:0;
    padding:0;
}

/* ===== SIDEBAR ===== */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100%;
    background: linear-gradient(180deg,#020617,#0f172a);
    color:#cbd5e1;
    padding-top:20px;
    transition: all 0.3s;
}

.sidebar .logo-header {
    text-align:center;
    margin-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,.08);
    padding-bottom:20px;
}

.sidebar .logo-header img {
    height:40px;
}

.nav-secondary {
    list-style: none;
    padding-left:0;
}

.nav-secondary a {
    display:flex;
    align-items:center;
    padding:12px 20px;
    margin:6px 12px;
    border-radius:12px;
    text-decoration:none;
    color:#cbd5e1;
    font-weight:500;
    transition:0.3s;
}

.nav-secondary a i {
    margin-right:12px;
    width:20px;
    text-align:center;
}

.nav-secondary a:hover {
    background: rgba(255,255,255,.08);
    color:#fff !important;
    transform: translateX(6px);
}

.nav-secondary .active {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff !important;
    font-weight:600;
}

/* ===== MAIN PANEL ===== */
.main-panel {
    margin-left:260px;
    padding:35px;
}

/* ===== PAGE CARD ===== */
.page-card {
    background:#fff;
    border-radius:18px;
    padding:28px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* ===== PAGE TITLE ===== */
.page-title {
    font-weight:800;
    font-size:24px;
    color: #1a202c;
    letter-spacing: -0.5px;
}

/* ===== TABLE ===== */
.table {
    border-collapse: separate;
    border-spacing: 0 10px;
}
.table thead {
    background: transparent;
}
.table thead th {
    background: #f8fafc;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 1px;
    border: none;
    padding: 15px;
}
.table tbody tr {
    background: #fff;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    transition: 0.3s;
}
.table tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    background: #fff;
}
.table td {
    padding: 20px 15px;
    border: none;
    color: #1e293b;
    font-size: 14px;
}
.table td:first-child { border-radius: 12px 0 0 12px; }
.table td:last-child { border-radius: 0 12px 12px 0; }

/* ===== BADGES ===== */
.customer-badge {
    background: #ecfdf5;
    color: #10b981;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
}
.phone-text {
    color: #64748b;
    font-weight: 500;
}
.address-text {
    color: #64748b;
    font-size: 13px;
    max-width: 200px;
    display: inline-block;
    line-height: 1.4;
}
.price-text {
    font-weight: 700;
    color: #059669;
}

/* ===== ACTIONS ===== */
.action-btns {
    display: flex;
    gap: 8px;
}
.btn-view {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e0f2fe;
    color: #0284c7;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-view:hover {
    background: #0284c7;
    color: #fff;
    transform: scale(1.1);
}
.btn-delete {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fee2e2;
    color: #ef4444;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-delete:hover {
    background: #ef4444;
    color: #fff;
    transform: scale(1.1);
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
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

<!-- ===== MAIN CONTENT ===== -->
<div class="main-panel">
<div class="page-card">

<h3 class="page-title mb-4"><i class="fas fa-shopping-cart text-success me-2"></i>Order Management</h3>

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead>
<tr>
    <th>Customer Name</th>
    <th>Mobile</th>
    <th>Delivery Address</th>
    <th>Items</th>
    <th>Total Amount</th>
    <th>Order Date</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i = 1;
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><span class="customer-badge"><?= htmlspecialchars($row['customer_name']); ?></span></td>
    <td><span class="phone-text"><?= !empty($row['mobile_number']) ? htmlspecialchars($row['mobile_number']) : '<small class="text-danger">N/A</small>'; ?></span></td>
    <td><span class="address-text"><?= !empty($row['customer_address']) ? htmlspecialchars($row['customer_address']) : '<small class="text-danger">N/A</small>'; ?></span></td>
    <td>
        <span class="badge bg-info text-dark"><?= $row['item_count']; ?> Products</span>
    </td>
    <td><span class="price-text">₹<?= number_format($row['grand_total'],2); ?></span></td>
    <td><span class="text-muted"><?= date("d M Y H:i", strtotime($row['order_date'])); ?></span></td>
    <td>
        <div class="action-btns">
            <a href="OrderDetails.php?name=<?= urlencode($row['customer_name']); ?>&date=<?= urlencode($row['order_date']); ?>" class="btn-view" title="View Details">
                <i class="fas fa-eye"></i>
            </a>
            <a href="?delete_order=1&name=<?= urlencode($row['customer_name']); ?>&date=<?= urlencode($row['order_date']); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this entire order?');" title="Delete Order">
                <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="7" class="text-center text-muted py-3">No Orders Found</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

<script src="assets/js/core/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
include "auth_check.php";
include "db_connect.php";

// DELETE ADMIN
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM admin_detail WHERE admin_id=$id");
    header("Location: admin list.php");
    exit;
}

// FETCH ADMINS
$result = mysqli_query($conn,"SELECT * FROM admin_detail ORDER BY admin_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/fonts.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin:0;
    padding:0;
    font-family:'Public Sans',sans-serif;
    background:#f1f5f9;
}

/* ===== SIDEBAR ===== */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg,#020617,#0f172a);
    color:#cbd5e1;
    padding-top:20px;
    box-shadow:6px 0 25px rgba(0,0,0,.25);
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

/* ===== NAVIGATION ===== */
.nav-secondary {
    list-style: none;
    padding-left:0;
    margin-top:10px;
}
.nav-secondary .nav-item {
    margin-bottom:6px;
}
.nav-secondary .nav-item a {
    display:flex;
    align-items:center;
    padding:12px 20px;
    margin:4px 12px;
    border-radius:12px;
    text-decoration:none;
    color:#cbd5e1;
    font-weight:500;
    font-size:15px;
    gap:12px;
    position:relative;
    transition:0.3s;
}
.nav-secondary .nav-item a i {
    width:22px;
    text-align:center;
    font-size:18px;
}

/* Hover effect */
.nav-secondary .nav-item a:hover {
    background: rgba(255,255,255,.08);
    color:#fff !important;
    transform: translateX(6px);
}

/* Active menu */
.nav-secondary .nav-item.active a {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff !important;
    font-weight:600;
}
.nav-secondary .nav-item.active a::before {
    content:"";
    position:absolute;
    left:0;
    top:10%;
    width:4px;
    height:80%;
    background:#22c55e;
    border-radius:6px;
}

/* ===== MAIN PANEL ===== */
.main-panel{
    margin-left:260px;
    padding:35px;
}
.page-card{
    background:#fff;
    border-radius:18px;
    padding:28px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* ===== TABLE ===== */
.table thead{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
}
.table th, .table td{
    vertical-align:middle;
    text-align:center;
}
.table tbody tr:hover{
    background:#f0fdf4;
}

/* ===== BUTTONS ===== */
.btn-add{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
    border:none;
    border-radius:10px;
}
.btn-add:hover{opacity:.9}
.btn-delete{
    background:#dc3545;
    color:#fff;
    border:none;
    border-radius:8px;
}

/* ===== TITLE ===== */
.page-title{
    font-weight:700;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <div class="logo-header">
        <a href="index.php"><img src="assets/img/Untitled.jpg" alt="Logo"></a>
    </div>

    <ul class="nav-secondary">
        <li class="nav-item"><a href="index.php"><i class="fas fa-chart-line"></i>Dashboard</a></li>
        <li class="nav-item active"><a href="admin list.php"><i class="fas fa-user-shield"></i>Admins</a></li>
        <li class="nav-item"><a href="Usermanagement.php"><i class="fas fa-users"></i>Users</a></li>
        <li class="nav-item"><a href="productmanagement.php"><i class="fas fa-box"></i>Products</a></li>
        <li class="nav-item"><a href="Categorymanagement.php"><i class="fas fa-th-large"></i>Categories</a></li>
        <li class="nav-item"><a href="OrderManagement.php"><i class="fas fa-shopping-cart"></i>Orders</a></li>
        <li class="nav-item"><a href="contactus.php"><i class="fas fa-address-book"></i>Contact Us</a></li>
        <li class="nav-item mt-4"><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
    </ul>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-panel">
<div class="page-card">

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle me-2"></i>
    Admin added successfully
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title"><i class="fas fa-user-shield me-2 text-success"></i>Admin Management</h3>
    <a href="admin login.php" class="btn btn-add"><i class=""></i> Add Admin</a>
</div>

<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr>
    <th>Id</th>
    <th>Name</th>
    <th>Email</th>
    <th width="120">Delete</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($row['admin_name']) ?></td>
    <td><?= htmlspecialchars($row['admin_email']) ?></td>
    <td>
        <a href="?delete=<?= $row['admin_id'] ?>" 
           onclick="return confirm('Are you sure you want to delete this admin?')" 
           class="btn btn-sm btn-delete text-white">
           <i class="fas fa-trash"></i>
        </a>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="4" class="text-muted py-4">No Admin Found</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

<script src="assets/js/core/jquery.3.2.1.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
</body>
</html>

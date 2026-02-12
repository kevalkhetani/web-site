<?php 
include "auth_check.php";

/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

/* ================= DELETE PRODUCT ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM product_detail WHERE product_id=$id");
    $_SESSION['success'] = "Product deleted successfully 🗑️";
    header("Location: productmanagement.php");
    exit;
}

/* ================= FETCH CATEGORIES ================= */
$categoryList = $conn->query("SELECT * FROM category_detail ORDER BY category_name ASC");

/* ================= CATEGORY FILTER ================= */
$filterCategory = "";
$where = "";

if (isset($_GET['category']) && $_GET['category'] != "") {
    $filterCategory = (int)$_GET['category'];
    $where = "WHERE p.category_id = $filterCategory";
}

/* ================= FETCH PRODUCTS ================= */
$result = $conn->query("
    SELECT p.*, c.category_name
    FROM product_detail p
    JOIN category_detail c ON p.category_id = c.category_id
    $where
    ORDER BY p.product_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/fonts.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background:#f1f5f9; font-family:'Public Sans',sans-serif; margin:0; }

/* ===== SIDEBAR ===== */
.sidebar { position:fixed; top:0; left:0; width:260px; height:100%; background:linear-gradient(180deg,#020617,#0f172a); color:#cbd5e1; padding-top:20px; transition:0.3s; }
.sidebar .logo-header { text-align:center; margin-bottom:20px; border-bottom:1px solid rgba(255,255,255,.08); padding-bottom:20px; }
.sidebar .logo-header img { height:40px; }
.nav-secondary { list-style:none; padding-left:0; }
.nav-secondary a { display:flex; align-items:center; padding:12px 20px; margin:6px 12px; border-radius:12px; text-decoration:none; color:#cbd5e1; font-weight:500; transition:0.3s; }
.nav-secondary a i { margin-right:12px; width:20px; text-align:center; }
.nav-secondary a:hover { background:rgba(255,255,255,.08); color:#fff !important; transform:translateX(6px); }
.nav-secondary .active { background:linear-gradient(135deg,#22c55e,#16a34a); color:#fff !important; font-weight:600; }

/* ===== MAIN PANEL ===== */
.main-panel { margin-left:260px; padding:35px; }
.page-card { background:#fff; border-radius:18px; padding:28px; box-shadow:0 15px 40px rgba(0,0,0,.08); }
.page-title { font-weight:800; font-size:24px; color:#1a202c; letter-spacing:-0.5px; }

/* ===== TABLE ===== */
.table { border-collapse:separate; border-spacing:0 10px; }
.table thead th { background:#f8fafc; color:#64748b; font-weight:600; text-transform:uppercase; font-size:12px; letter-spacing:1px; border:none; padding:15px; text-align:center; }
.table tbody tr { background:#fff; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05); transition:0.3s; }
.table tbody tr:hover { transform:translateY(-2px); box-shadow:0 10px 15px -3px rgba(0,0,0,0.1); }
.table td { padding:15px; border:none; color:#1e293b; font-size:14px; vertical-align:middle; text-align:center; }
.table td:first-child { border-radius:12px 0 0 12px; }
.table td:last-child { border-radius:0 12px 12px 0; }

.product-img { width:55px; height:55px; aspect-ratio:1/1; object-fit:cover; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
.category-badge { background:#ecfdf5; color:#10b981; padding:5px 12px; border-radius:8px; font-size:12px; font-weight:700; }
.price-text { font-weight:700; color:#059669; }

/* ===== BUTTONS ===== */
.btn-premium-add { background:linear-gradient(135deg,#22c55e,#16a34a); color:#fff; border-radius:12px; padding:10px 22px; font-weight:700; border:none; transition:0.3s; box-shadow:0 10px 20px rgba(34,197,94,0.2); }
.btn-premium-add:hover { color:#fff; transform:translateY(-2px); box-shadow:0 15px 25px rgba(34,197,94,0.3); }

.action-btns { display:flex; gap:8px; justify-content:center; }
.btn-edit-sm { background:#f0fdf4; color:#16a34a; border-radius:10px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; transition:0.3s; text-decoration:none; }
.btn-edit-sm:hover { background:#16a34a; color:#fff; transform:scale(1.1); }
.btn-delete-sm { background:#fee2e2; color:#ef4444; border-radius:10px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; transition:0.3s; text-decoration:none; }
.btn-delete-sm:hover { background:#ef4444; color:#fff; transform:scale(1.1); }

/* FILTER */
.filter-box { background:#f8fafc; border-radius:15px; padding:15px; border:1px solid #e2e8f0; margin-bottom:25px; }
.form-select-premium { border-radius:10px; border:1px solid #e2e8f0; padding:10px 15px; font-weight:500; }
</style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">
    <div class="logo-header">
        <img src="assets/img/Untitled.jpg">
    </div>

    <ul class="nav-secondary">
        <li><a href="index.php"><i class="fas fa-chart-line"></i><span>Dashboard</span></a></li>
        <li><a href="admin list.php"><i class="fas fa-user-shield"></i><span>Admins</span></a></li>
        <li><a href="Usermanagement.php"><i class="fas fa-users"></i><span>Users</span></a></li>
        <li><a href="productmanagement.php" class="active"><i class="fas fa-box"></i><span>Products</span></a></li>
        <li><a href="Categorymanagement.php"><i class="fas fa-th-large"></i><span>Categories</span></a></li>
        <li><a href="OrderManagement.php"><i class="fas fa-shopping-cart"></i><span>Orders</span></a></li>
        <li><a href="contactus.php"><i class="fas fa-address-book"></i><span>Contact Us</span></a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
    </ul>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-panel">
<div class="page-card">

<?php if(isset($_SESSION['success'])){ ?>
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4">
    <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success']; ?>
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); } ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title"><i class="fas fa-box text-success me-2"></i>Product Management</h3>
    <a href="add product.php" class="btn btn-premium-add">
        <i></i>Add Product
    </a>
</div>

<div class="filter-box">
<form method="GET" class="row g-3 align-items-center">
    <div class="col-auto">
        <label class="fw-bold text-muted small"><i class="fas fa-filter me-1"></i>Category Filter:</label>
    </div>
    <div class="col-md-3">
        <select name="category" class="form-select form-select-premium" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php while($cat = $categoryList->fetch_assoc()){ ?>
                <option value="<?= $cat['category_id']; ?>" <?= ($filterCategory==$cat['category_id'])?'selected':''; ?>>
                    <?= htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
</form>
</div>

<div class="table-responsive">
<table class="table table-hover">
<thead>
<tr>
    <th>#</th>
    <th>Image</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
if($result->num_rows>0){
while($row=$result->fetch_assoc()){
?>
<tr>
    <td class="fw-bold text-muted"><?= $i++; ?></td>
    <td><img src="../../online-Grocery-Store-User%20panel/images/<?= htmlspecialchars($row['product_image']); ?>" class="product-img" alt="<?= htmlspecialchars($row['product_name']); ?>"></td>
    <td><div class="fw-bold"><?= htmlspecialchars($row['product_name']); ?></div></td>
    <td><span class="category-badge"><?= htmlspecialchars($row['category_name']); ?></span></td>
    <td><span class="price-text">₹<?= number_format($row['product_price'],2); ?></span></td>
    <td>
        <div class="action-btns">
            <a href="editproduct.php?id=<?= $row['product_id']; ?>" class="btn-edit-sm" title="Edit Product">
                <i class="fas fa-edit"></i>
            </a>
            <a href="?delete=<?= $row['product_id']; ?>" class="btn-delete-sm" title="Delete Product"
               onclick="return confirm('Are you sure you want to delete this product?')">
                <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="6" class="text-muted py-5 text-center">
        <i class="fas fa-box-open d-block fs-1 mb-3"></i>
        No Products Found
    </td>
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

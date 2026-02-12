<?php
include "auth_check.php";

// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "online_grocery_store");
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// GET PRODUCT ID
if(!isset($_GET['id'])){
    header("Location: productmanagement.php");
    exit;
}
$id = (int)$_GET['id'];

// FETCH PRODUCT DATA
$product_q = mysqli_query($conn, "SELECT * FROM product_detail WHERE product_id=$id");
$product = mysqli_fetch_assoc($product_q);
if(!$product){
    header("Location: productmanagement.php");
    exit;
}

// FETCH CATEGORIES
$categories = [];
$cat_q = mysqli_query($conn, "SELECT * FROM category_detail ORDER BY category_name ASC");
while ($c = mysqli_fetch_assoc($cat_q)) {
    $categories[] = $c;
}

// UPDATE PRODUCT
if (isset($_POST['update'])) {
    $name        = mysqli_real_escape_string($conn,$_POST['product_name']);
    $category_id = (int)$_POST['category_id'];
    $description = mysqli_real_escape_string($conn,$_POST['product_description']);
    $unit        = mysqli_real_escape_string($conn,$_POST['product_unit']);
    $price       = (float)$_POST['product_price'];
    $discount    = (int)$_POST['product_discount'];

    $imagePath = "../../online-Grocery-Store-User panel/images/";

    // IMAGE UPDATE
    if (!empty($_FILES['product_image']['name'])) {
        // DELETE OLD IMAGE
        if (!empty($product['product_image']) && file_exists($imagePath.$product['product_image'])) {
            unlink($imagePath.$product['product_image']);
        }

        $tmp   = $_FILES['product_image']['tmp_name'];
        $ext   = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        $image = time().".".$ext;
        move_uploaded_file($tmp, $imagePath.$image);

        $sql = "UPDATE product_detail SET
                product_name='$name',
                category_id=$category_id,
                product_description='$description',
                product_unit='$unit',
                product_price='$price',
                product_discount='$discount',
                product_image='$image'
                WHERE product_id=$id";
    } else {
        $sql = "UPDATE product_detail SET
                product_name='$name',
                category_id=$category_id,
                product_description='$description',
                product_unit='$unit',
                product_price='$price',
                product_discount='$discount'
                WHERE product_id=$id";
    }

    if(mysqli_query($conn, $sql)){
        $_SESSION['success'] = "Product updated successfully ✅";
        header("Location: productmanagement.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product | Grocery Admin Panel</title>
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
.premium-card { background:rgba(255,255,255,0.95); border-radius:28px; box-shadow:0 25px 50px rgba(0,0,0,0.08); overflow:hidden; border:none; }
.card-header-premium { background:linear-gradient(135deg, #22c55e 0%, #16a34a 100%); padding:30px; color:white; }
.header-icon { width:54px; height:54px; background:rgba(255,255,255,0.2); border-radius:15px; display:flex; align-items:center; justify-content:center; margin-right:20px; }
.header-icon i { font-size:1.5rem; }

.card-body-premium { padding:40px; }
.form-section { background:#f8fafc; border-radius:20px; padding:25px; margin-bottom:25px; border:1px solid #e2e8f0; }
.section-header { display:flex; align-items:center; gap:12px; margin-bottom:20px; border-bottom:2px solid #22c55e20; padding-bottom:12px; }
.section-header h6 { margin:0; font-weight:700; color:#1e293b; }

.form-control, .form-select { border-radius:12px; padding:12px 18px; border:2px solid #e2e8f0; font-weight:500; }
.form-control:focus, .form-select:focus { border-color:#22c55e; box-shadow:0 0 0 4px rgba(34,197,94,0.1); }

.image-preview-group { display:flex; gap:20px; align-items:center; }
.preview-box { width:120px; height:120px; border-radius:15px; border:3px dashed #cbd5e1; padding:5px; overflow:hidden; background:#fff; }
.preview-box img { width:100%; height:100%; object-fit:cover; border-radius:10px; }

.btn-update { width:100%; padding:16px; background:linear-gradient(135deg,#22c55e,#16a34a); color:white; border:none; border-radius:16px; font-weight:700; font-size:1.1rem; box-shadow:0 8px 25px rgba(34,197,94,0.3); transition:0.3s; }
.btn-update:hover { transform:translateY(-2px); box-shadow:0 12px 30px rgba(34,197,94,0.4); color:white; }
</style>
</head>

<body>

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

<div class="main-panel">
    <div class="premium-card">
        <div class="card-header-premium d-flex align-items-center">
            <div class="header-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                <h4 class="m-0 fw-bold">Edit Product</h4>
                <p class="m-0 small text-white-50">Modify product details and pricing</p>
            </div>
            <a href="productmanagement.php" class="ms-auto btn btn-light btn-sm rounded-pill px-3 fw-bold">
                <i class="fas fa-times me-1"></i> Cancel
            </a>
        </div>

        <div class="card-body-premium">
            <form method="POST" enctype="multipart/form-data">
                
                <!-- Info Section -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-info-circle text-success"></i>
                        <h6>Product Information</h6>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="small fw-bold text-muted mb-2">Product Name</label>
                            <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product['product_name']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted mb-2">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach($categories as $c){ ?>
                                <option value="<?= $c['category_id'] ?>" <?= $c['category_id']==$product['category_id']?'selected':'' ?>>
                                    <?= htmlspecialchars($c['category_name']) ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted mb-2">Description</label>
                            <textarea name="product_description" class="form-control" rows="3" required><?= htmlspecialchars($product['product_description']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Pricing Section -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-tags text-success"></i>
                        <h6>Pricing & Unit</h6>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted mb-2">Unit</label>
                            <input type="text" name="product_unit" class="form-control" value="<?= htmlspecialchars($product['product_unit']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted mb-2">Price (₹)</label>
                            <input type="number" step="0.01" name="product_price" class="form-control" value="<?= $product['product_price'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted mb-2">Discount (%)</label>
                            <input type="number" name="product_discount" class="form-control" value="<?= $product['product_discount'] ?>">
                        </div>
                    </div>
                </div>

                <!-- Image Section -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-image text-success"></i>
                        <h6>Product Image</h6>
                    </div>
                    <div class="image-preview-group">
                        <div class="preview-box" id="preview">
                            <img src="../../online-Grocery-Store-User panel/images/<?= htmlspecialchars($product['product_image']) ?>">
                        </div>
                        <div class="flex-grow-1">
                            <label class="small fw-bold text-muted d-block mb-2">Change Image</label>
                            <input type="file" name="product_image" class="form-control" onchange="previewImage(this)">
                        </div>
                    </div>
                </div>

                <button type="submit" name="update" class="btn btn-update mt-2">
                    <i class="fas fa-save me-2"></i> Update Product
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#preview img').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<script src="assets/js/core/bootstrap.bundle.min.js"></script>
</body>
</html>

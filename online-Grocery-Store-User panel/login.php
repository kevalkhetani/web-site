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
   CREATE CART TABLE IF NOT EXISTS
================================ */
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_product (user_id, product_id)
)");

/* ===============================
   LOGOUT HANDLING
================================ */
if(isset($_GET['logout'])){
    // Clear session but keep cart data in database (already saved)
    session_destroy();
    header("Location: login.php");
    exit();
}

/* ===============================
   FUNCTION: LOAD CART FROM DATABASE
================================ */
function loadCartFromDatabase($conn, $user_id) {
    $cart = [];
    $result = mysqli_query($conn, "SELECT product_id, quantity FROM user_cart WHERE user_id = $user_id");
    if($result) {
        while($row = mysqli_fetch_assoc($result)) {
            $cart[$row['product_id']] = $row['quantity'];
        }
    }
    return $cart;
}

/* ===============================
   USER LOGIN LOGIC ONLY
================================ */
if(isset($_POST['login'])){

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM user_detail WHERE User_email='$email'";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) === 1){
        $user = mysqli_fetch_assoc($res);

        if(password_verify($password, $user['User_password'])){

            // ✅ USER SESSION ONLY
            $_SESSION['user_id'] = $user['User_id'];
            $_SESSION['user']    = $user['User_name'];

            // ✅ LOAD SAVED CART FROM DATABASE
            $saved_cart = loadCartFromDatabase($conn, $user['User_id']);
            
            // Merge with current session cart (if any items were added before login)
            if(!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Merge: Add saved cart items to current session cart
            foreach($saved_cart as $product_id => $quantity) {
                if(isset($_SESSION['cart'][$product_id])) {
                    // If product already in session cart, add quantities
                    $_SESSION['cart'][$product_id] += $quantity;
                } else {
                    // If not in session, add from saved cart
                    $_SESSION['cart'][$product_id] = $quantity;
                }
            }

            // ✅ USER HOME PAGE
            header("Location: index2.php");
            exit();

        } else {
            $error = "Invalid Email or Password";
        }
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login | Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background-image: url('is.jpg');
    background-size: cover;
    background-position: center;
    min-height:100vh;
    font-family: 'Segoe UI', sans-serif;
}
body::before{
    content:"";
    position:fixed;
    inset:0;
    background: rgba(0,0,0,0.6);
    z-index:-1;
}

/* LOGIN BOX */
.login-wrapper{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-box{
    background: rgba(255,255,255,0.97);
    width:400px;
    padding:35px 30px;
    border-radius:20px;
    box-shadow:0 18px 45px rgba(0,0,0,0.45);
}

.login-box h3{
    text-align:center;
    font-weight:800;
    color:#1b5e20;
}

.form-control{
    border-radius:12px;
    height:48px;
    padding-left:45px;
}

.input-icon{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#2f7d32;
}

.btn-login{
    background:linear-gradient(135deg,#2f7d32,#1b5e20);
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:700;
}

.forgot-link{
    display:block;
    text-align:right;
    margin-bottom:10px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="login-wrapper">
<div class="login-box">

    <div class="text-center mb-3">
        <img src="Untitled.jpg" height="55">
    </div>

    <h3>Welcome Back 👋</h3>
    <p class="text-center text-muted mb-4">Login to continue shopping</p>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger text-center p-2">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <!-- EMAIL -->
        <div class="mb-3 position-relative">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" name="email" class="form-control"
                   placeholder="Email Address" required>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3 position-relative">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" name="password" class="form-control"
                   placeholder="Password" required>
        </div>

        <a href="Forgotpassword.php" class="forgot-link text-success">
            Forgot Password?
        </a>

        <button type="submit" name="login" class="btn btn-login w-100 text-white">
            Login
        </button>
    </form>

    <div class="text-center mt-3">
        <small>
            Don't have an account?
            <a href="register.php" class="fw-bold text-success">Register</a>
        </small>
    </div>

</div>
</div>

</body>
</html>

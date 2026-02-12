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
   REGISTER LOGIC
================================ */
if(isset($_POST['register'])){

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $check = mysqli_query($conn,"SELECT User_id FROM user_detail WHERE User_email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already registered');</script>";
    }else{

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert = mysqli_query($conn,"
            INSERT INTO user_detail
            (User_name, User_email, User_password)
            VALUES
            ('$name','$email','$hashed_password')
        ");

        if($insert){
            echo "<script>alert('Registration Successful! Please login.');</script>";
            header("Location: login.php");
            exit();
        }else{
            echo "<script>alert('Registration Failed');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Online Grocery Store</title>
<link rel="icon" type="image/png" href="images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background-image:url('is.jpg');
    background-size:cover;
    background-position:center;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Segoe UI', sans-serif;
}
body::before{
    content:"";
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.6);
    z-index:-1;
}

/* upgraded card */
.register-box{
    background:rgba(255,255,255,0.97);
    width:430px;
    padding:35px 30px;
    border-radius:20px;
    box-shadow:0 20px 45px rgba(0,0,0,0.45);
    animation:fadeIn .6s ease;
}
@keyframes fadeIn{
    from{opacity:0; transform:translateY(15px);}
    to{opacity:1; transform:translateY(0);}
}

.register-box h3{
    text-align:center;
    font-weight:800;
    color:#1b5e20;
}

.form-control{
    border-radius:12px;
    padding-left:45px;
    height:48px;
}

.input-icon{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#2f7d32;
}

.btn-register{
    background:linear-gradient(135deg,#2f7d32,#1b5e20);
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:700;
    letter-spacing:.3px;
}
.btn-register:hover{
    opacity:.9;
}

.password-box{
    position:relative;
}
.password-box i.toggle-password{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#666;
}
</style>
</head>

<body>

<div class="register-box">

    <div class="text-center mb-3">
        <img src="Untitled.jpg" height="55">
    </div>

    <h3>Create Account</h3>
    <p class="text-center text-muted mb-4">Join us & shop fresh groceries</p>

    <form method="POST">

        <!-- NAME -->
        <div class="mb-3 position-relative">
            <i class="bi bi-person input-icon"></i>
            <input type="text" name="name" class="form-control"
                   placeholder="Full Name" required>
        </div>

        <!-- EMAIL -->
        <div class="mb-3 position-relative">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" name="email" class="form-control"
                   placeholder="Email Address" required>
        </div>

        <!-- PASSWORD -->
        <div class="password-box mb-3">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" name="password" id="password"
                   class="form-control" placeholder="Password" required>
            <i class="bi bi-eye-slash toggle-password" data-target="password"></i>
        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="password-box mb-3">
            <i class="bi bi-shield-lock input-icon"></i>
            <input type="password" id="confirm_password"
                   class="form-control" placeholder="Confirm Password" required>
            <i class="bi bi-eye-slash toggle-password" data-target="confirm_password"></i>
        </div>

        <button type="submit" name="register"
                class="btn btn-register w-100">
            Create Account
        </button>
    </form>

    <div class="text-center mt-3">
        Already have an account?
        <a href="login.php" class="fw-bold text-success">Login</a>
    </div>

</div>

<script>
// Toggle password visibility
document.querySelectorAll(".toggle-password").forEach(icon => {
    icon.addEventListener("click", () => {
        const target = document.getElementById(icon.dataset.target);
        if (target.type === "password") {
            target.type = "text";
            icon.classList.replace("bi-eye-slash","bi-eye");
        } else {
            target.type = "password";
            icon.classList.replace("bi-eye","bi-eye-slash");
        }
    });
});

// Confirm password validation
document.querySelector("form").addEventListener("submit", function(e){
    const password = document.getElementById("password").value;
    const confirm_password = document.getElementById("confirm_password").value;
    if(password !== confirm_password){
        e.preventDefault();
        alert("Passwords do not match!");
    }
});
</script>

</body>
</html>

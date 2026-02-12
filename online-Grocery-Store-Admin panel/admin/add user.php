<?php
$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$success = "";
$error = "";

/* ===============================
   ADD USER LOGIC
================================ */
if (isset($_POST['add_user'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    if ($name == "" || $email == "" || $phone == "" || $password == "") {
        $error = "All fields are required!";
    } else {

        // Check email exists
        $check = $conn->query("SELECT * FROM user_detail WHERE User_email='$email'");
        if ($check->num_rows > 0) {
            $error = "Email already exists!";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO user_detail (User_name, User_email, User_phone, User_password)
                          VALUES ('$name','$email','$phone','$hashed_password')");

            $success = "User added successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add User | Grocery Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
    position: relative;
    overflow-x: hidden;
}

/* Animated Background Shapes */
body::before {
    content: '';
    position: fixed;
    top: -150px;
    right: -150px;
    width: 400px;
    height: 400px;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(16, 185, 129, 0.1));
    border-radius: 50%;
    animation: float 8s ease-in-out infinite;
    z-index: 0;
}

body::after {
    content: '';
    position: fixed;
    bottom: -100px;
    left: -100px;
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 51, 234, 0.08));
    border-radius: 50%;
    animation: float 10s ease-in-out infinite reverse;
    z-index: 0;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(5deg); }
}

/* Main Container */
.main-container {
    position: relative;
    z-index: 1;
    padding: 40px 20px;
    max-width: 700px;
    margin: 0 auto;
}

/* Back Button */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: white;
    border: none;
    border-radius: 14px;
    color: #64748b;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    margin-bottom: 30px;
}

.back-btn:hover {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
    transform: translateX(-5px);
    box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
}

.back-btn i {
    transition: transform 0.3s ease;
}

.back-btn:hover i {
    transform: translateX(-3px);
}

/* Premium Card */
.premium-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 28px;
    padding: 0;
    box-shadow: 
        0 25px 50px rgba(0, 0, 0, 0.08),
        0 0 0 1px rgba(255, 255, 255, 0.8) inset;
    overflow: hidden;
    animation: slideUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Card Header */
.card-header-premium {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 50%, #15803d 100%);
    padding: 35px 40px;
    position: relative;
    overflow: hidden;
}

.card-header-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.5;
}

.header-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.header-icon i {
    font-size: 2rem;
    color: white;
}

.header-text h1 {
    color: white;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 5px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.header-text p {
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.95rem;
    margin: 0;
}

/* Card Body */
.card-body-premium {
    padding: 40px;
}

/* Alerts */
.alert-premium {
    border: none;
    border-radius: 16px;
    padding: 18px 24px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 15px;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-5px); }
    40%, 80% { transform: translateX(5px); }
}

.alert-danger-premium {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    color: #dc2626;
    box-shadow: 0 4px 15px rgba(220, 38, 38, 0.1);
}

.alert-success-premium {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    color: #16a34a;
    box-shadow: 0 4px 15px rgba(22, 163, 74, 0.1);
}

.alert-premium i {
    font-size: 1.3rem;
}

/* Form Sections */
.form-section {
    background: linear-gradient(135deg, #fafafa, #f5f5f5);
    border-radius: 20px;
    padding: 28px;
    margin-bottom: 25px;
    border: 1px solid rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.form-section:hover {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transform: translateY(-2px);
}

.section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(34, 197, 94, 0.15);
}

.section-icon {
    width: 42px;
    height: 42px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
}

.section-icon i {
    color: white;
    font-size: 1.1rem;
}

.section-header h6 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

/* Form Controls */
.form-floating-premium {
    position: relative;
    margin-bottom: 0;
}

.form-floating-premium .form-control {
    height: 60px;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px 18px 8px;
    font-size: 1rem;
    font-weight: 500;
    color: #1e293b;
    background: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-floating-premium .form-control:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.15);
    background: white;
}

.form-floating-premium label {
    position: absolute;
    top: 50%;
    left: 18px;
    transform: translateY(-50%);
    font-size: 0.95rem;
    color: #94a3b8;
    font-weight: 500;
    pointer-events: none;
    transition: all 0.2s ease;
    background: transparent;
    padding: 0;
}

.form-floating-premium .form-control:focus + label,
.form-floating-premium .form-control:not(:placeholder-shown) + label {
    top: 12px;
    transform: translateY(0);
    font-size: 0.75rem;
    color: #22c55e;
    font-weight: 600;
}

/* Input Icons */
.input-icon-wrapper {
    position: relative;
    margin-bottom: 18px;
}

.input-icon {
    position: absolute;
    right: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #cbd5e1;
    font-size: 1.1rem;
    transition: color 0.3s ease;
    z-index: 5;
}

.input-icon-wrapper:focus-within .input-icon {
    color: #22c55e;
}

/* Floating Label Animation Fix */
.form-floating-premium .form-control::placeholder {
    color: transparent;
}

/* Submit Button */
.btn-submit-premium {
    width: 100%;
    padding: 18px 30px;
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 50%, #15803d 100%);
    color: white;
    border: none;
    border-radius: 16px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(34, 197, 94, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    position: relative;
    overflow: hidden;
    margin-top: 15px;
}

.btn-submit-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.btn-submit-premium:hover::before {
    left: 100%;
}

.btn-submit-premium:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(34, 197, 94, 0.4);
}

.btn-submit-premium:active {
    transform: translateY(-1px);
}

.btn-submit-premium i {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.btn-submit-premium:hover i {
    transform: translateX(5px);
}

/* Responsive */
@media (max-width: 768px) {
    .main-container {
        padding: 20px 15px;
    }
    
    .card-header-premium {
        padding: 25px 20px;
    }
    
    .header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .header-text h1 {
        font-size: 1.5rem;
    }
    
    .card-body-premium {
        padding: 25px 20px;
    }
    
    .form-section {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="main-container">

<!-- Back Button -->
<a href="Usermanagement.php" class="back-btn">
    <i class="fas fa-arrow-left"></i>
    <span>Back to Users</span>
</a>

<!-- Premium Card -->
<div class="premium-card">

    <!-- Header -->
    <div class="card-header-premium">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="header-text">
                <h1>Add New User</h1>
                <p>Fill in the details to add a new user to your store</p>
            </div>
        </div>
    </div>

    <!-- Body -->
    <div class="card-body-premium">

        <!-- Error Alert -->
        <?php if($error): ?>
        <div class="alert-premium alert-danger-premium">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $error ?></span>
        </div>
        <?php endif; ?>

        <!-- Success Alert -->
        <?php if($success): ?>
        <div class="alert-premium alert-success-premium">
            <i class="fas fa-check-circle"></i>
            <span><?= $success ?></span>
        </div>
        <?php endif; ?>

        <form method="POST">

            <!-- User Information Section -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h6>User Information</h6>
                </div>

                <div class="input-icon-wrapper">
                    <div class="form-floating-premium">
                        <input type="text" name="name" class="form-control" placeholder=" " required>
                        <label>Full Name</label>
                    </div>
                    <i class="fas fa-user input-icon"></i>
                </div>

                <div class="input-icon-wrapper">
                    <div class="form-floating-premium">
                        <input type="email" name="email" class="form-control" placeholder=" " required>
                        <label>Email Address</label>
                    </div>
                    <i class="fas fa-envelope input-icon"></i>
                </div>

                <div class="input-icon-wrapper">
                    <div class="form-floating-premium">
                        <input type="text" name="phone" class="form-control" placeholder=" " required>
                        <label>Phone Number</label>
                    </div>
                    <i class="fas fa-phone input-icon"></i>
                </div>

                <div class="input-icon-wrapper" style="margin-bottom: 0;">
                    <div class="form-floating-premium">
                        <input type="password" name="password" class="form-control" placeholder=" " required>
                        <label>Password</label>
                    </div>
                    <i class="fas fa-lock input-icon"></i>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit-premium" name="add_user">
                <i class="fas fa-save"></i>
                <span>Save User</span>
                <i class="fas fa-arrow-right"></i>
            </button>

        </form>
    </div>
</div>

</div>

</body>
</html>

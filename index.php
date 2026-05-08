<?php
session_start();
include 'db.php';

if(isset($_SESSION['user'])) {
    if($_SESSION['user']['role'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: menu.php");
    }
    exit();
}

$error = '';
$message = '';

if(isset($_GET['msg']) && $_GET['msg'] == 'loggedout'){
    $message = "You have been successfully logged out. See you again! 🥰";
}

if(isset($_POST['login'])){
    $email = sanitize($_POST['email']);
    $password = md5($_POST['password']);
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if($res->num_rows > 0){
        $_SESSION['user'] = $res->fetch_assoc();
        if($_SESSION['user']['role'] == 'admin'){
            header("Location: admin_dashboard.php");
        } else {
            header("Location: menu.php");
        }
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Ice Cream Delights</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page-body">
    <div class="login-wrapper">
        <!-- LEFT SIDE - Shop Information -->
        <div class="login-info">
            <h1>🍦 Ice Cream Delights</h1>
            <p class="subtitle">Your happiness in every scoop! ✨</p>
            
            <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
            <div class="location-detail">
                <i class="fas fa-location-dot"></i>
                <span>Binalonan, Pangasinan 2436</span>
            </div>
            <div class="location-detail">
                <i class="fas fa-store"></i>
                <span>McArthur Highway, Binalonan</span>
            </div>
            
            <h3><i class="fas fa-clock"></i> Store Hours</h3>
            <div class="shop-hours">
                <p><i class="fas fa-sun"></i> Monday - Friday: 8:00 AM - 8:00 PM</p>
                <p><i class="fas fa-moon"></i> Saturday - Sunday: 10:00 AM - 9:00 PM</p>
                <p><i class="fas fa-calendar-alt"></i> Holiday: 10:00 AM - 6:00 PM</p>
            </div>
            
            <h3><i class="fas fa-headset"></i> Contact Us</h3>
            <div class="contact-info">
                <p><i class="fas fa-phone-alt"></i> +63 912 345 6789</p>
                <p><i class="fas fa-envelope"></i> hello@icecreamelights.com</p>
                <p><i class="fab fa-facebook-messenger"></i> Ice Cream Delights</p>
            </div>
            
            <div class="social-links-info">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
            
            <div class="weather-info">
                <div>
                    <i class="fas fa-sun" style="color: #FFD700;"></i>
                    <span class="temp">30°C</span>
                </div>
                <div>Sunny ☀️</div>
                <div>Binalonan, PH</div>
            </div>
            
            <div class="tagline">
                <i class="fas fa-heart" style="color: #ff6b8a;"></i> 
                Made with love in Binalonan, Pangasinan
                <i class="fas fa-heart" style="color: #ff6b8a;"></i>
            </div>
        </div>
        
        <!-- RIGHT SIDE - Login Form -->
        <div class="login-form">
            <div class="logo-icon">🍦</div>
            <h2>Welcome Back!</h2>
            
            <?php if($message): ?>
                <div class="logout-success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group-centered">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group-centered">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn-login-centered">
                    <i class="fas fa-arrow-right"></i> Login
                </button>
            </form>
            
            <div class="login-footer-centered">
                New here? <a href="register.php">Create an account</a>
            </div>
        </div>
    </div>
</body>
</html>
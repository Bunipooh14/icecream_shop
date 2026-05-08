<?php
include 'db.php';

$success = '';
$error = '';

if(isset($_POST['register'])){
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = md5($_POST['password']);
    $confirm = md5($_POST['confirm_password']);
    
    if($password != $confirm){
        $error = "Passwords do not match!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $name, $email, $password);
        if($stmt->execute()){
            $success = "Registration successful! <a href='index.php'>Login here</a>";
        } else {
            $error = "Email already exists!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="register-page-body">
    <div class="register-wrapper">
        <!-- LEFT SIDE - Shop Information -->
        <div class="register-info">
            <h1>🍦 Ice Cream Paradise</h1>
            <p class="subtitle">Join us and get sweet rewards! 🎁</p>
            
            <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
            <div class="location-detail">
                <i class="fas fa-location-dot"></i>
                <span>Binalonan, Pangasinan 2436</span>
            </div>
            <div class="location-detail">
                <i class="fas fa-store"></i>
                <span>McArthur Highway, Binalonan Public Market</span>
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
                <p><i class="fas fa-envelope"></i> hello@icecreamparadise.com</p>
                <p><i class="fab fa-facebook-messenger"></i> Ice Cream Paradise PH</p>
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
        
        <!-- RIGHT SIDE - Register Form -->
        <div class="register-form">
            <div class="logo-icon">🍦✨</div>
            <h2>Create Account</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group-centered">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Full Name" required>
                </div>
                <div class="input-group-centered">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group-centered">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="input-group-centered">
                    <i class="fas fa-check-circle"></i>
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" name="register" class="btn-login-centered">
                    <i class="fas fa-user-plus"></i> Register
                </button>
            </form>
            
            <div class="login-footer-centered">
                Already have an account? <a href="index.php">Login here</a>
            </div>
        </div>
    </div>
</body>
</html>
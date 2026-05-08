<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$user_id = $_SESSION['user']['user_id'];
$message = '';
$error = '';
$password_error = '';

// UPDATE PROFILE
if(isset($_POST['update_profile'])){
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    
    $check = $conn->prepare("SELECT * FROM users WHERE email = ? AND user_id != ?");
    $check->bind_param("si", $email, $user_id);
    $check->execute();
    $check_result = $check->get_result();
    
    if($check_result->num_rows > 0){
        $error = "Email already exists!";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE user_id=?");
        $stmt->bind_param("ssi", $name, $email, $user_id);
        if($stmt->execute()){
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $message = "Profile updated successfully!";
        } else {
            $error = "Failed to update profile!";
        }
    }
}

// CHANGE PASSWORD
if(isset($_POST['change_password'])){
    $old = md5($_POST['old_password']);
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    if($new !== $confirm){
        $password_error = "New password and confirm password do not match!";
    } elseif(strlen($new) < 8){
        $password_error = "Password must be at least 8 characters long!";
    } else {
        $new_hashed = md5($new);
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id=? AND password=?");
        $stmt->bind_param("is", $user_id, $old);
        $stmt->execute();
        
        if($stmt->get_result()->num_rows > 0){
            $stmt2 = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
            $stmt2->bind_param("si", $new_hashed, $user_id);
            if($stmt2->execute()){
                $message = "Password changed successfully!";
            } else {
                $password_error = "Failed to change password!";
            }
        } else {
            $password_error = "Current password is incorrect!";
        }
    }
}

$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-user-circle"></i> My Profile</h2>
            <div class="nav-links">
                <a href="menu.php"><i class="fas fa-ice-cream"></i> Menu</a>
                <a href="my_orders.php"><i class="fas fa-box"></i> My Orders</a>
                <a href="#" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            <?php if($password_error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?= $password_error ?>
                </div>
            <?php endif; ?>
            
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-icon">👤</div>
                    <h3>Personal Information</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email Address</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="btn-save">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
                
                <div class="profile-card">
                    <div class="profile-icon">🔒</div>
                    <h3>Change Password</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Current Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="old_password" id="old_password" placeholder="Enter current password" required>
                                <i class="fas fa-eye toggle-password" data-target="old_password"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-key"></i> New Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="new_password" id="new_password" placeholder="Enter new password (min. 8 characters)" required>
                                <i class="fas fa-eye toggle-password" data-target="new_password"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-check-circle"></i> Confirm New Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm new password" required>
                                <i class="fas fa-eye toggle-password" data-target="confirm_password"></i>
                            </div>
                        </div>
                        <button type="submit" name="change_password" class="btn-save">
                            <i class="fas fa-exchange-alt"></i> Change Password
                        </button>
                    </form>
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i> Password must be at least 8 characters
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <div class="modal-icon">🚪🍦</div>
            <h3>Are you sure?</h3>
            <p>You're about to log out from Ice Cream Paradise.<br>Come back soon for more sweetness! ✨</p>
            <div class="modal-buttons">
                <a href="#" class="btn cancel-btn"><i class="fas fa-arrow-left"></i> Cancel</a>
                <a href="logout.php?confirm=yes" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Yes, Logout</a>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('logoutModal');
        const logoutBtn = document.querySelector('.logout-btn');
        const cancelBtn = document.querySelector('.cancel-btn');

        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            modal.classList.add('show');
        });

        cancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            modal.classList.remove('show');
        });

        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.remove('show');
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                modal.classList.remove('show');
            }
        });

        document.querySelectorAll('.toggle-password').forEach(function(icon) {
            icon.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>
</html>
<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    die("Access denied!");
}
include 'db.php';

$users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='Pending'")->fetch_assoc()['c'];
$total_sales = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='Completed'")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-crown"></i> Admin Dashboard</h2>
            <div class="nav-links">
                <a href="admin_dashboard.php"><i class="fas fa-home"></i> Home</a>
                <a href="manage_products.php"><i class="fas fa-ice-cream"></i> Products</a>
                <a href="manage_users.php"><i class="fas fa-users"></i> Users</a>
                <a href="admin_orders.php"><i class="fas fa-box"></i> Orders</a>
                <!-- Direct logout for admin - no confirmation -->
                <a href="logout.php?confirm=yes"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <h2><i class="fas fa-chart-line"></i> Dashboard Overview</h2>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-number"><?= $users ?></div><div class="stat-label">Total Users</div></div>
                <div class="stat-card"><div class="stat-icon">🍦</div><div class="stat-number"><?= $products ?></div><div class="stat-label">Total Products</div></div>
                <div class="stat-card"><div class="stat-icon">📦</div><div class="stat-number"><?= $orders ?></div><div class="stat-label">Total Orders</div></div>
                <div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-number"><?= $pending ?></div><div class="stat-label">Pending Orders</div></div>
                <div class="stat-card"><div class="stat-icon">💰</div><div class="stat-number">₱<?= number_format($total_sales,2) ?></div><div class="stat-label">Total Sales</div></div>
            </div>
            
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 25px;">
                <a href="manage_products.php" class="btn" style="text-align: center; justify-content: center;"><i class="fas fa-plus"></i> Add Product</a>
                <a href="admin_orders.php" class="btn" style="text-align: center; justify-content: center;"><i class="fas fa-truck"></i> Process Orders</a>
                <a href="manage_users.php" class="btn" style="text-align: center; justify-content: center;"><i class="fas fa-user-plus"></i> Manage Users</a>
            </div>
        </div>
    </div>
</body>
</html>
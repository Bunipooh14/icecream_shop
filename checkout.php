<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header("Location: cart_view.php");
    exit();
}

$user_id = $_SESSION['user']['user_id'];
$total = 0;

foreach($cart as $id => $qty){
    $stmt = $conn->prepare("SELECT price FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $price = $stmt->get_result()->fetch_assoc()['price'];
    $total += $price * $qty;
}

$stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Pending')");
$stmt->bind_param("id", $user_id, $total);
$stmt->execute();
$order_id = $conn->insert_id;

foreach($cart as $id => $qty){
    $stmt = $conn->prepare("SELECT price FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $price = $stmt->get_result()->fetch_assoc()['price'];
    
    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("iiid", $order_id, $id, $qty, $price);
    $stmt2->execute();
}

unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmed - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .success-wrapper {
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .success-card {
            background: white;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid #ffd1dc;
        }
        .checkmark {
            font-size: 5rem;
            animation: bounce 0.6s ease;
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        .success-card h2 {
            color: #ff6b8a !important;
            -webkit-text-fill-color: #ff6b8a !important;
            background: none !important;
            margin-top: 20px;
        }
        .success-card p {
            color: #000000 !important;
            font-size: 1rem;
            margin: 15px 0;
        }
        .order-number {
            font-size: 1.2rem;
            font-weight: bold;
            color: #ff6b8a !important;
        }
        .success-card .btn {
            margin: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-check-circle"></i> Order Confirmed</h2>
            <div class="nav-links">
                <a href="menu.php"><i class="fas fa-ice-cream"></i> Menu</a>
                <a href="logout.php?confirm=yes"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="success-wrapper">
                <div class="success-card">
                    <div class="checkmark">✅🍦</div>
                    <h2>Order Placed Successfully!</h2>
                    <p>Your order <span class="order-number">#<?= $order_id ?></span> has been received.</p>
                    <p>We'll notify you once your order is ready. 🍦</p>
                    <div style="margin-top: 30px;">
                        <a href="my_orders.php" class="btn"><i class="fas fa-box"></i> My Orders</a>
                        <a href="menu.php" class="btn" style="background: transparent; border: 2px solid #ffb6c1; color: #ff6b8a;"><i class="fas fa-ice-cream"></i> Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
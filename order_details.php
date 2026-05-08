<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$order_id = $_GET['id'];
$user_id = $_SESSION['user']['user_id'];

// For admin, can view any order
if($_SESSION['user']['role'] == 'admin'){
    $stmt = $conn->prepare("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.user_id WHERE o.order_id = ?");
    $stmt->bind_param("i", $order_id);
} else {
    $stmt = $conn->prepare("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.user_id WHERE o.order_id = ? AND o.user_id = ?");
    $stmt->bind_param("ii", $order_id, $user_id);
}
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order){
    die("Order not found!");
}

$items = $conn->query("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = $order_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .order-details-container {
            background: white;
            border-radius: 25px;
            padding: 30px;
            margin-top: 20px;
        }
        .order-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            background: #fff5f7;
            padding: 20px;
            border-radius: 20px;
        }
        .order-summary-item {
            text-align: center;
        }
        .order-summary-item .label {
            font-size: 12px;
            color: #cc7a8a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .order-summary-item .value {
            font-size: 18px;
            font-weight: 600;
            color: #ff6b8a;
            margin-top: 5px;
        }
        .product-image-order {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #ffb6c1;
        }
        .product-name-order {
            font-weight: 600;
            color: #333;
        }
        .order-table th, .order-table td {
            vertical-align: middle;
        }
        .back-btn {
            margin-bottom: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-receipt"></i> Order Details #<?= $order_id ?></h2>
            <div class="nav-links">
                <?php if($_SESSION['user']['role'] == 'admin'): ?>
                    <a href="admin_orders.php"><i class="fas fa-arrow-left"></i> Back to Orders</a>
                <?php else: ?>
                    <a href="my_orders.php"><i class="fas fa-arrow-left"></i> Back to My Orders</a>
                <?php endif; ?>
                <a href="logout.php?confirm=yes"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="order-details-container">
                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="order-summary-item">
                        <div class="label">Order ID</div>
                        <div class="value">#<?= $order['order_id'] ?></div>
                    </div>
                    <div class="order-summary-item">
                        <div class="label">Customer</div>
                        <div class="value"><?= htmlspecialchars($order['name']) ?></div>
                    </div>
                    <div class="order-summary-item">
                        <div class="label">Order Date</div>
                        <div class="value"><?= date('F d, Y h:i A', strtotime($order['order_date'])) ?></div>
                    </div>
                    <div class="order-summary-item">
                        <div class="label">Total Amount</div>
                        <div class="value">₱<?= number_format($order['total_price'],2) ?></div>
                    </div>
                    <div class="order-summary-item">
                        <div class="label">Status</div>
                        <div class="value">
                            <?php
                                $statusClass = '';
                                if($order['status'] == 'Pending') $statusClass = 'badge-pending';
                                elseif($order['status'] == 'Processing') $statusClass = 'badge-processing';
                                elseif($order['status'] == 'Completed') $statusClass = 'badge-completed';
                                else $statusClass = 'badge-pending';
                            ?>
                            <span class="badge <?= $statusClass ?>"><?= $order['status'] ?></span>
                        </div>
                    </div>
                </div>
                
                <h3 style="margin-bottom: 20px;"><i class="fas fa-boxes"></i> Items Ordered</h3>
                <div class="table-responsive order-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($item = $items->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="uploads/<?= $item['image'] ?>" class="product-image-order" onerror="this.src='uploads/default.jpg'">
                                    </td>
                                    <td><strong class="product-name-order"><?= htmlspecialchars($item['name']) ?></strong></td>
                                    <td>x<?= $item['quantity'] ?></td>
                                    <td>₱<?= number_format($item['price'],2) ?></td>
                                    <td>₱<?= number_format($item['price'] * $item['quantity'],2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background: #fff5f7;">
                                <td colspan="4" style="text-align: right;"><strong>Grand Total:</strong></td>
                                <td><strong style="color: #ff6b8a; font-size: 1.2rem;">₱<?= number_format($order['total_price'],2) ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div style="margin-top: 30px; text-align: center;">
                    <a href="<?= $_SESSION['user']['role'] == 'admin' ? 'admin_orders.php' : 'my_orders.php' ?>" class="btn">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
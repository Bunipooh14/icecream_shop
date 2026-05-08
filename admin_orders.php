<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') die("Access denied!");
include 'db.php';

if(isset($_POST['update_status'])){
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
    $stmt->bind_param("si", $_POST['status'], $_POST['order_id']);
    $stmt->execute();
    header("Location: admin_orders.php");
    exit();
}

$orders = $conn->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Orders - Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .order-preview-items {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .order-preview-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ffb6c1;
        }
        .order-preview-more {
            font-size: 11px;
            color: #ff9eb0;
            background: #fff5f7;
            padding: 2px 8px;
            border-radius: 20px;
        }
        .order-status-select {
            padding: 6px 10px;
            border-radius: 20px;
            border: 1px solid #ffd1dc;
            background: #fffafb;
            font-size: 12px;
        }
        .view-details-btn {
            padding: 5px 12px;
            font-size: 12px;
        }
        .admin-order-table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-box"></i> All Orders</h2>
            <div class="nav-links">
                <a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                <a href="logout.php?confirm=yes"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="table-responsive">
                <table class="admin-order-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = $orders->fetch_assoc()): 
                            // Get order items with images
                            $items_query = $conn->query("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = " . $order['order_id']);
                            $items = [];
                            while($item = $items_query->fetch_assoc()){
                                $items[] = $item;
                            }
                        ?>
                            <tr>
                                <td><strong>#<?= $order['order_id'] ?></strong></td>
                                <td><i class="fas fa-user"></i> <?= htmlspecialchars($order['name']) ?></td>
                                <td>
                                    <div class="order-preview-items">
                                        <?php 
                                        $display_count = 0;
                                        foreach($items as $index => $item): 
                                            if($display_count < 3):
                                        ?>
                                            <img src="uploads/<?= $item['image'] ?>" class="order-preview-img" onerror="this.src='uploads/default.jpg'" title="<?= htmlspecialchars($item['name']) ?>">
                                        <?php 
                                            $display_count++;
                                            endif;
                                        endforeach; 
                                        if(count($items) > 3): 
                                        ?>
                                            <span class="order-preview-more">+<?= count($items) - 3 ?> more</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?= date('M d, Y h:i A', strtotime($order['order_date'])) ?></td>
                                <td>₱<?= number_format($order['total_price'],2) ?></td>
                                <td>
                                    <form method="POST" style="display: flex; gap: 5px; flex-wrap: wrap;">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        <select name="status" class="order-status-select">
                                            <option <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
                                            <option <?= $order['status']=='Processing'?'selected':'' ?>>Processing</option>
                                            <option <?= $order['status']=='Completed'?'selected':'' ?>>Completed</option>
                                            <option <?= $order['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-small"><i class="fas fa-save"></i></button>
                                    </form>
                                </td>
                                <td>
                                    <a href="order_details.php?id=<?= $order['order_id'] ?>" class="btn btn-small view-details-btn">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if($orders->num_rows == 0): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 50px;">
                                    <i class="fas fa-box-open" style="font-size: 3rem; color: #ffb6c1;"></i>
                                    <p style="margin-top: 15px;">No orders yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
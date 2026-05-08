<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user'){
    header("Location: index.php");
    exit();
}
include 'db.php';

$user_id = $_SESSION['user']['user_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional styles for order table */
        .order-table {
            width: 100%;
            overflow-x: auto;
        }
        .order-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-table th, .order-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ffe4e8;
        }
        .order-table th {
            background: linear-gradient(135deg, #ffb6c1, #ff9eb0);
            color: white;
        }
        .order-table tr:hover td {
            background: #fff5f7;
        }
        .display-order-id {
            font-weight: bold;
            color: #ff6b8a;
            font-size: 1.1rem;
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending {
            background: #fff0f3;
            color: #ff9eb0;
            border: 1px solid #ffd1dc;
        }
        .badge-processing {
            background: #fff3e0;
            color: #ffa726;
            border: 1px solid #ffcc80;
        }
        .badge-completed {
            background: #e8f5e9;
            color: #66bb6a;
            border: 1px solid #a5d6a7;
        }
        .badge-cancelled {
            background: #ffebee;
            color: #ef5350;
            border: 1px solid #ffcdd2;
        }
        .empty-orders {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-orders i {
            font-size: 4rem;
            color: #ffb6c1;
            margin-bottom: 20px;
        }
        .empty-orders p {
            color: #cc7a8a;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-box"></i> My Orders</h2>
            <div class="nav-links">
                <a href="menu.php"><i class="fas fa-ice-cream"></i> Menu</a>
                <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                <a href="#" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if($orders->num_rows == 0): ?>
                <div class="empty-orders">
                    <i class="fas fa-box-open"></i>
                    <p>You haven't placed any orders yet.</p>
                    <a href="menu.php" class="btn" style="margin-top: 20px; display: inline-block;"><i class="fas fa-ice-cream"></i> Start Ordering</a>
                </div>
            <?php else: ?>
                <div class="order-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1; // AUTO-RESET ORDER ID COUNTER
                            while($order = $orders->fetch_assoc()): 
                            ?>
                                <tr>
                                    <!-- DISPLAY AUTO-INCREMENT NUMBER instead of real order_id -->
                                    <td class="display-order-id">#<?= $counter++ ?></td>
                                    <td><?= date('F d, Y h:i A', strtotime($order['order_date'])) ?></td>
                                    <td>₱<?= number_format($order['total_price'], 2) ?></td>
                                    <td>
                                        <?php
                                            $statusClass = '';
                                            if($order['status'] == 'Pending') $statusClass = 'badge-pending';
                                            elseif($order['status'] == 'Processing') $statusClass = 'badge-processing';
                                            elseif($order['status'] == 'Completed') $statusClass = 'badge-completed';
                                            elseif($order['status'] == 'Cancelled') $statusClass = 'badge-cancelled';
                                            else $statusClass = 'badge-pending';
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= $order['status'] ?></span>
                                    </td>
                                    <td>
                                        <a href="order_details.php?id=<?= $order['order_id'] ?>" class="btn" style="padding: 8px 20px;"><i class="fas fa-eye"></i> View</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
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
    </script>
</body>
</html>
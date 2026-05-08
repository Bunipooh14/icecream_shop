<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

foreach($cart as $id => $qty){
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if($product){
        $subtotal = $product['price'] * $qty;
        $items[] = ['product' => $product, 'quantity' => $qty, 'subtotal' => $subtotal];
        $total += $subtotal;
    }
}

if(isset($_POST['update'])){
    foreach($_POST['qty'] as $id => $qty){
        if($qty <= 0){
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart_view.php");
    exit();
}

if(isset($_GET['remove'])){
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart_view.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart - Ice Cream Paradise</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .empty-cart-message {
            text-align: center;
            padding: 80px 20px;
        }
        .empty-cart-message i {
            font-size: 5rem;
            color: #ffb6c1;
            margin-bottom: 20px;
        }
        .empty-cart-message p {
            color: #000000 !important;
            font-size: 1.3rem;
            font-weight: 500;
            margin-top: 20px;
        }
        .empty-cart-message .btn {
            margin-top: 25px;
            display: inline-block;
        }
        button, .btn {
    background: linear-gradient(135deg, #ffb6c1, #ff9eb0);
    color: white;
    padding: 12px 28px;
    border: none;
    border-radius: 51px;
    font-size: 38px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(255, 158, 176, 0.3);
}
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-shopping-cart"></i> My Cart</h2>
            <div class="nav-links">
                <a href="menu.php"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
                <a href="#" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if(empty($items)): ?>
                <div class="empty-cart-message">
                    <i class="fas fa-shopping-cart"></i>
                    <p>🛒 Your cart is empty! 🛒</p>
                    <a href="menu.php" class="btn"><i class="fas fa-ice-cream"></i> Start Ordering</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($items as $item): ?>
                                    <tr>
                                        <td><strong><i class="fas fa-ice-cream"></i> <?= htmlspecialchars($item['product']['name']) ?></strong></td>
                                        <td>₱<?= number_format($item['product']['price'],2) ?></td>
                                        <td><input type="number" name="qty[<?= $item['product']['product_id'] ?>]" value="<?= $item['quantity'] ?>" min="0" style="width: 80px; text-align: center;"></td>
                                        <td>₱<?= number_format($item['subtotal'],2) ?></td>
                                        <td><a href="?remove=<?= $item['product']['product_id'] ?>" class="btn-danger" style="padding: 8px 18px;"><i class="fas fa-trash"></i> Remove</a></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background: rgba(255, 182, 193, 0.1);">
                                    <td colspan="3"><strong>Total Amount</strong></td>
                                    <td colspan="2"><strong style="font-size: 1.5rem; color: #ff6b8a;">₱<?= number_format($total,2) ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="display: flex; gap: 15px; margin-top: 30px; justify-content: flex-end;">
                        <button type="submit" name="update" class="btn-warning"><i class="fas fa-sync-alt"></i> Update Cart</button>
                        <a href="checkout.php" class="btn"><i class="fas fa-credit-card"></i> Checkout</a>
                    </div>
                </form>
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
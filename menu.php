<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
if($search){
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR flavor LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM products");
}
$stmt->execute();
$products = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu - Ice Cream Delights</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        .no-image {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, rgba(255,107,107,0.2), rgba(78,205,196,0.2));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-ice-cream"></i> Ice Cream Paradise</h2>
            <div class="nav-links">
                <a href="menu.php"><i class="fas fa-ice-cream"></i> Menu</a>
                <a href="cart_view.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="my_orders.php"><i class="fas fa-box"></i> My Orders</a>
                <a href="profile.php"><i class="fas fa-user-circle"></i> <?= $_SESSION['user']['name'] ?></a>
                <a href="#" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <h2><i class="fas fa-magic"></i> Our Premium Collection</h2>
            <div class="search-bar">
                <form method="GET" style="display: flex; width: 100%; gap: 10px;">
                    <input type="text" name="search" placeholder="🔍 Search by name or flavor..." value="<?= $search ?>">
                    <button type="submit"><i class="fas fa-search"></i> Search</button>
                </form>
            </div>
            <div class="product-grid">
                <?php while($row = $products->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="card-content">
                            <?php 
                                $imagePath = 'uploads/' . $row['image'];
                                if(!file_exists($imagePath) || $row['image'] == 'default.jpg'){
                                    // Show emoji if no image
                                    $flavorEmoji = [
                                        'Chocolate' => '🍫',
                                        'Strawberry' => '🍓',
                                        'Vanilla' => '🍦',
                                        'Mango' => '🥭',
                                        'Cookies' => '🍪',
                                        'default' => '🍨'
                                    ];
                                    $emoji = $flavorEmoji[$row['flavor']] ?? '🍨';
                                    echo '<div class="no-image">' . $emoji . '</div>';
                                } else {
                                    echo '<img src="' . $imagePath . '" class="product-image" alt="' . htmlspecialchars($row['name']) . '">';
                                }
                            ?>
                            <h3><?= htmlspecialchars($row['name']) ?></h3>
                            <p><i class="fas fa-tag"></i> <?= htmlspecialchars($row['flavor']) ?></p>
                            <div class="price">₱<?= number_format($row['price'], 2) ?></div>
                            <a href="add_to_cart.php?id=<?= $row['product_id'] ?>" class="btn"><i class="fas fa-cart-plus"></i> Add to Cart</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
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
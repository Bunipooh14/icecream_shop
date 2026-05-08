<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') die("Access denied!");
include 'db.php';

// Create uploads folder if not exists
if(!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

// ADD PRODUCT with IMAGE
if(isset($_POST['add_product'])){
    $name = sanitize($_POST['name']);
    $flavor = sanitize($_POST['flavor']);
    $price = sanitize($_POST['price']);
    
    $image_name = 'default.jpg';
    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['product_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)){
            $image_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['product_image']['tmp_name'], 'uploads/' . $image_name);
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO products (name, flavor, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $flavor, $price, $image_name);
    $stmt->execute();
    
    header("Location: manage_products.php");
    exit();
}

// UPDATE PRODUCT
if(isset($_POST['update_product'])){
    $id = $_POST['product_id'];
    $name = sanitize($_POST['edit_name']);
    $flavor = sanitize($_POST['edit_flavor']);
    $price = sanitize($_POST['edit_price']);
    
    $image_name = $_POST['current_image'];
    if(isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] == 0){
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['edit_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)){
            if($image_name != 'default.jpg' && file_exists('uploads/' . $image_name)){
                unlink('uploads/' . $image_name);
            }
            $image_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['edit_image']['tmp_name'], 'uploads/' . $image_name);
        }
    }
    
    $stmt = $conn->prepare("UPDATE products SET name=?, flavor=?, price=?, image=? WHERE product_id=?");
    $stmt->bind_param("ssdsi", $name, $flavor, $price, $image_name, $id);
    $stmt->execute();
    
    header("Location: manage_products.php");
    exit();
}

// DELETE PRODUCT
if(isset($_GET['delete'])){
    $stmt = $conn->prepare("SELECT image FROM products WHERE product_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if($product && $product['image'] != 'default.jpg' && file_exists('uploads/' . $product['image'])){
        unlink('uploads/' . $product['image']);
    }
    
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: manage_products.php");
    exit();
}

// Get all products
$products = $conn->query("SELECT * FROM products ORDER BY product_id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products - Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .image-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
        }
        .preview-img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 10px;
            margin-top: 10px;
            display: none;
        }
        .form-row {
            margin-bottom: 15px;
        }
        .form-row label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #000000 !important;  /* BLACK LABELS */
        }
        .form-row input {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid rgba(255,182,193,0.5);
            background: rgba(255,240,243,0.9);
            color: #333;
        }
        .form-row input[type="file"] {
            padding: 8px;
        }
        button {
            cursor: pointer;
        }
        .product-table {
            width: 100%;
            overflow-x: auto;
        }
        .product-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .product-table th, .product-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ffe4e8;
            vertical-align: middle;
        }
        .product-table th {
            background: linear-gradient(135deg, #ffb6c1, #ff9eb0);
            color: white;
        }
        .btn-small {
            padding: 5px 12px;
            font-size: 12px;
            margin: 2px;
        }
        .flex-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .display-id {
            font-weight: bold;
            color: #ff6b8a;
            font-size: 16px;
        }
        
        /* Edit Modal Styles */
        .edit-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(15px);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }
        .edit-modal.show {
            display: flex;
        }
        .edit-modal-content {
            background: white;
            border-radius: 30px;
            padding: 35px;
            max-width: 500px;
            width: 90%;
            border: 1px solid #ffd1dc;
        }
        .edit-modal-content h3 {
            margin-bottom: 25px;
            text-align: center;
            color: #ff6b8a;
        }
        .edit-modal-content .form-group {
            margin-bottom: 20px;
        }
        .edit-modal-content label {
            display: block;
            margin-bottom: 8px;
            color: #000000;
            font-weight: 500;
        }
        .edit-modal-content input {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #ffd1dc;
            background: #fffafb;
            color: #333;
        }
        .edit-modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 25px;
        }
        .current-image-preview {
            text-align: center;
            margin-bottom: 20px;
        }
        .current-image-preview img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 20px;
            border: 2px solid #ffb6c1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-ice-cream"></i> Manage Products</h2>
            <div class="nav-links">
                <a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                <a href="logout.php?confirm=yes"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <!-- ADD PRODUCT SECTION -->
            <div style="background: rgba(255,245,247,0.8); border-radius: 20px; padding: 25px; margin-bottom: 30px;">
                <h3 style="margin-bottom: 20px; color: #ff6b8a;"><i class="fas fa-plus-circle"></i> Add New Product</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        <div class="form-row">
                            <label><i class="fas fa-font"></i> Product Name</label>
                            <input type="text" name="name" placeholder="e.g., Chocolate Dream" required>
                        </div>
                        <div class="form-row">
                            <label><i class="fas fa-tag"></i> Flavor</label>
                            <input type="text" name="flavor" placeholder="e.g., Chocolate" required>
                        </div>
                        <div class="form-row">
                            <label>₱ Price</label>
                            <input type="number" step="0.01" name="price" placeholder="e.g., 89.00" required>
                        </div>
                        <div class="form-row">
                            <label><i class="fas fa-image"></i> Product Image</label>
                            <input type="file" name="product_image" accept="image/*" onchange="previewAddImage(this)">
                            <img id="addPreview" class="preview-img">
                        </div>
                    </div>
                    <div style="margin-top: 20px; text-align: right;">
                        <button type="submit" name="add_product" class="btn"><i class="fas fa-plus"></i> Add Product</button>
                    </div>
                </form>
            </div>

            <!-- PRODUCT LIST SECTION -->
            <div style="background: rgba(255,245,247,0.8); border-radius: 20px; padding: 25px;">
                <h3 style="margin-bottom: 20px; color: #ff6b8a;"><i class="fas fa-list"></i> Product List</h3>
                <div class="product-table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Flavor</th>
                                <th>₱ Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while($p = $products->fetch_assoc()): 
                            ?>
                                <tr>
                                    <td class="display-id"><?= $counter++ ?></td>
                                    <td>
                                        <img src="uploads/<?= $p['image'] ?>" class="image-thumb" onerror="this.src='uploads/default.jpg'">
                                    </td>
                                    <td><?= htmlspecialchars($p['name']) ?></td>
                                    <td><?= htmlspecialchars($p['flavor']) ?></td>
                                    <td>₱<?= number_format($p['price'], 2) ?></td>
                                    <td>
                                        <div class="flex-buttons">
                                            <button type="button" class="btn btn-small edit-btn" 
                                                data-id="<?= $p['product_id'] ?>"
                                                data-name="<?= htmlspecialchars($p['name']) ?>"
                                                data-flavor="<?= htmlspecialchars($p['flavor']) ?>"
                                                data-price="<?= $p['price'] ?>"
                                                data-image="<?= $p['image'] ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <a href="?delete=<?= $p['product_id'] ?>" class="btn-danger btn-small" style="padding: 5px 12px; text-decoration: none; border-radius: 30px;" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i> Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if($counter == 1): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px;">
                                        <i class="fas fa-ice-cream" style="font-size: 3rem; color: #ffb6c1;"></i>
                                        <p style="margin-top: 15px;">No products yet. Add your first product above!</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" class="edit-modal">
        <div class="edit-modal-content">
            <h3><i class="fas fa-edit"></i> Edit Product</h3>
            <form method="POST" enctype="multipart/form-data" id="editForm">
                <input type="hidden" name="product_id" id="edit_product_id">
                <input type="hidden" name="current_image" id="edit_current_image">
                
                <div class="current-image-preview">
                    <img id="edit_current_image_preview" src="" alt="Current Image">
                    <p style="margin-top: 8px; font-size: 12px; color: #999;">Current Image</p>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-font"></i> Product Name</label>
                    <input type="text" name="edit_name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Flavor</label>
                    <input type="text" name="edit_flavor" id="edit_flavor" required>
                </div>
                <div class="form-group">
                    <label>₱ Price</label>
                    <input type="number" step="0.01" name="edit_price" id="edit_price" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Change Image (Optional)</label>
                    <input type="file" name="edit_image" accept="image/*" onchange="previewEditImage(this)">
                    <img id="editPreview" class="preview-img" style="margin-top: 10px;">
                </div>
                <div class="edit-modal-buttons">
                    <button type="button" class="btn" onclick="closeEditModal()" style="background: #ccc;"><i class="fas fa-times"></i> Cancel</button>
                    <button type="submit" name="update_product" class="btn"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add product image preview
        function previewAddImage(input) {
            const preview = document.getElementById('addPreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
        
        // Edit image preview
        function previewEditImage(input) {
            const preview = document.getElementById('editPreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
        
        // Open Edit Modal with product data
        const editButtons = document.querySelectorAll('.edit-btn');
        const editModal = document.getElementById('editModal');
        
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const flavor = this.dataset.flavor;
                const price = this.dataset.price;
                const image = this.dataset.image;
                
                document.getElementById('edit_product_id').value = id;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_flavor').value = flavor;
                document.getElementById('edit_price').value = price;
                document.getElementById('edit_current_image').value = image;
                document.getElementById('edit_current_image_preview').src = 'uploads/' + image;
                document.getElementById('editPreview').style.display = 'none';
                
                editModal.classList.add('show');
            });
        });
        
        // Close Edit Modal
        function closeEditModal() {
            editModal.classList.remove('show');
        }
        
        // Close modal when clicking outside
        editModal.addEventListener('click', function(e) {
            if (e.target === editModal) {
                closeEditModal();
            }
        });
        
        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && editModal.classList.contains('show')) {
                closeEditModal();
            }
        });
    </script>
</body>
</html>
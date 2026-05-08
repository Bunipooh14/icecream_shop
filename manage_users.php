<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') die("Access denied!");
include 'db.php';

// DELETE USER
if(isset($_GET['delete'])){
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: manage_users.php");
    exit();
}

// UPDATE USER
if(isset($_POST['update'])){
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE user_id=?");
    $stmt->bind_param("sssi", $_POST['name'], $_POST['email'], $_POST['role'], $_POST['user_id']);
    $stmt->execute();
    header("Location: manage_users.php");
    exit();
}

$users = $conn->query("SELECT * FROM users ORDER BY user_id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .display-user-id {
            font-weight: bold;
            color: #ff6b8a;
            font-size: 1rem;
            text-align: center;
        }
        .user-table input, .user-table select {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid #ffd1dc;
            background: #fffafb;
            width: 100%;
        }
        .user-table button {
            padding: 6px 12px;
            font-size: 12px;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .current-user-badge {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2><i class="fas fa-users"></i> Manage Users</h2>
            <div class="nav-links">
                <a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                <a href="logout.php?confirm=yes"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $counter = 1; // AUTO-RESET USER ID COUNTER
                        while($u = $users->fetch_assoc()): 
                        ?>
                        <tr>
                            <form method="POST" style="display: contents;">
                                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                
                                <!-- DISPLAY AUTO-INCREMENT NUMBER instead of real user_id -->
                                <td class="display-user-id">
                                    <?= $counter++ ?>
                                    <?php if($u['user_id'] == $_SESSION['user']['user_id']): ?>
                                        <span class="current-user-badge">(You)</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>" required>
                                </td>
                                
                                <td>
                                    <input type="email" name="email" value="<?= htmlspecialchars($u['email']) ?>" required>
                                </td>
                                
                                <td>
                                    <select name="role">
                                        <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                        <option value="user" <?= $u['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                    </select>
                                </td>
                                
                                <td class="action-buttons">
                                    <button type="submit" name="update" class="btn btn-small">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                    <?php if($u['user_id'] != $_SESSION['user']['user_id']): ?>
                                        <a href="?delete=<?= $u['user_id'] ?>" class="btn-danger btn-small" style="padding: 6px 12px; text-decoration: none; border-radius: 30px;" onclick="return confirm('Delete this user? This will also delete their orders!')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    <?php else: ?>
                                        <span class="btn-warning btn-small" style="padding: 6px 12px; opacity: 0.6; cursor: not-allowed;">
                                            <i class="fas fa-lock"></i> Cannot delete self
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($counter == 1): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 50px;">
                                    <i class="fas fa-users" style="font-size: 3rem; color: #ffb6c1;"></i>
                                    <p style="margin-top: 15px;">No users found.</p>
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
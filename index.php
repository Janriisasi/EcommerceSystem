<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'db.php';

// Get statistics
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$products_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$orders_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Ecommerce System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="users/users.php">Users</a></li>
            <li><a href="products/products.php">Products</a></li>
            <li><a href="orders/orders.php">Orders</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="welcome-section">
            <h1>Welcome to Ecommerce Management System</h1>
            <p>Hello, <?php echo $_SESSION['username']; ?>! Manage your ecommerce business efficiently.</p>
        </div>

        <div class="features">
            <div class="feature-box">
                <h3>Total Users</h3>
                <p style="font-size: 48px; color: #3498db; font-weight: bold;"><?php echo $users_count; ?></p>
                <a href="users/users.php" class="btn btn-primary">Manage Users</a>
            </div>

            <div class="feature-box">
                <h3>Total Products</h3>
                <p style="font-size: 48px; color: #27ae60; font-weight: bold;"><?php echo $products_count; ?></p>
                <a href="products/products.php" class="btn btn-success">Manage Products</a>
            </div>

            <div class="feature-box">
                <h3>Total Orders</h3>
                <p style="font-size: 48px; color: #f39c12; font-weight: bold;"><?php echo $orders_count; ?></p>
                <a href="orders/orders.php" class="btn btn-warning">Manage Orders</a>
            </div>
        </div>
    </div>
</body>
</html>
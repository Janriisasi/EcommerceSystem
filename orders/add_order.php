<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../db.php';

// Fetch users for dropdown
$users_sql = "SELECT user_id, username FROM users";
$users_result = mysqli_query($conn, $users_sql);

// Fetch products for dropdown
$products_sql = "SELECT product_id, product_name, price FROM products";
$products_result = mysqli_query($conn, $products_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $total_price = $_POST['total_price'];
    $order_status = $_POST['order_status'];
    $payment_method = $_POST['payment_method'];
    
    $sql = "INSERT INTO orders (user_id, product_id, quantity, total_price, order_status, payment_method) 
            VALUES ($user_id, $product_id, $quantity, $total_price, '$order_status', '$payment_method')";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: orders.php');
        exit();
    } else {
        $error = 'Error: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Order - Ecommerce System</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../users/users.php">Users</a></li>
            <li><a href="../products/products.php">Products</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Add New Order</h2>
            
            <?php if (isset($error)): ?>
                <div class="message message-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Customer</label>
                    <select name="user_id" required>
                        <option value="">Select Customer</option>
                        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                            <option value="<?php echo $user['user_id']; ?>"><?php echo $user['username']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Product</label>
                    <select name="product_id" id="product_id" required>
                        <option value="">Select Product</option>
                        <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                            <option value="<?php echo $product['product_id']; ?>" data-price="<?php echo $product['price']; ?>">
                                <?php echo $product['product_name']; ?> - ₱<?php echo number_format($product['price'], 2); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" id="quantity" min="1" required>
                </div>
                
                <div class="form-group">
                    <label>Total Price</label>
                    <input type="number" name="total_price" id="total_price" step="0.01" readonly required>
                </div>
                
                <div class="form-group">
                    <label>Order Status</label>
                    <select name="order_status" required>
                        <option value="">Select Status</option>
                        <option value="Processing">Processing</option>
                        <option value="Shipped">Shipped</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Debit Card">Debit Card</option>
                        <option value="GCash">GCash</option>
                        <option value="PayMaya">PayMaya</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-success">Add Order</button>
                <a href="orders.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <script>
        const productSelect = document.getElementById('product_id');
        const quantityInput = document.getElementById('quantity');
        const totalPriceInput = document.getElementById('total_price');

        function calculateTotal() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const quantity = parseInt(quantityInput.value) || 0;
            totalPriceInput.value = (price * quantity).toFixed(2);
        }

        productSelect.addEventListener('change', calculateTotal);
        quantityInput.addEventListener('input', calculateTotal);
    </script>
</body>
</html>